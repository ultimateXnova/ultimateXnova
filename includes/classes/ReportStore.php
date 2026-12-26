<?php

/**
 * ultimateXnova: battle reports in the database. They are stored compressed ("z:" and base64),
 * reports from earlier versions are plain serialized text and stay readable.
 */
class ReportStore
{
    public static function pack(array $report): string
    {
        return 'z:'.base64_encode((string) gzdeflate(serialize($report), 6));
    }

    /** the report as an array, empty when it is damaged */
    public static function unpack(string $stored): array
    {
        if (str_starts_with($stored, 'z:'))
        {
            $stored = (string) @gzinflate((string) base64_decode(substr($stored, 2)));
        }
        $report = @unserialize($stored, ['allowed_classes' => false]);

        return is_array($report) ? $report : [];
    }

    /** compresses reports of earlier versions, a few per run (daily job); one that would not come back the same stays as it is */
    public static function shrink(int $limit = 3000): int
    {
        $db = Database::get();
        $done = 0;
        foreach ($db->select("SELECT rid, raport FROM %%RW%% WHERE raport LIKE 'a:%' LIMIT ".$limit.';') as $row)
        {
            $report = self::unpack($row['raport']);
            $packed = self::pack($report);
            if ($report === [] || serialize(self::unpack($packed)) !== $row['raport'])
            {
                continue;
            }
            $db->update('UPDATE %%RW%% SET raport = :r WHERE rid = :id;', [':r' => $packed, ':id' => $row['rid']]);
            ++$done;
        }

        return $done;
    }
}
