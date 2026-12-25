<?php

/**
*  ultimateXnova
*  based on work by Jan-Otto Kröpke 2009-2016
 *
 * For the full copyright and license information, please view the LICENSE
 *
 * @package ultimateXnova
 * @author Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2009 Lucky
 * @copyright 2016 Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2022 Koray Karakuş <koraykarakus@yahoo.com>
 * @copyright 2024 Pfahli (https://github.com/Pfahli)
 * @licence MIT
 * @version 1.8.x Koray Karakuş <koraykarakus@yahoo.com>
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

// Turkce'ye Ibrahim Senyer tarafindan cevirilmistir. Butun Haklari saklidir (C) 2013
// Copyright (C) 2010-2012 Slaver
// Translated into Turkish by Ibraihm Senyer . All rights reversed (C) 2013
// Copyright (C) 2010-2012 Slaver

$LNG['and'] = 've';

//----------------------------------------------------------------------------//
//SYSTEM
$LNG['sys_attacker_lostunits'] = "Saldıran taraf toplam:";
$LNG['sys_defender_lostunits'] = "Savunan taraf toplam:";
$LNG['sys_units'] = "ünite kaybetti";
$LNG['debree_field_1'] = "Şu an bu alan koordinatlarında bulunan:";
$LNG['debree_field_2'] = ".";
$LNG['sys_moonproba'] = "Bir Ayın ortaya Çıkma şansı: ";
$LNG['sys_moonbuilt'] = "Boşta bulunan anormal miktardaki metal ve kristal maddeleri birbirini çekiyor ve gezegenin etrafında bir uydu oluşturuyor%s [%d:%d:%d] !";
$LNG['sys_attack_title'] = "Bu Filolar: ";
$LNG['sys_attack_round'] = "Round";
$LNG['sys_attack_attacker_pos'] = "Saldıran";
$LNG['sys_attack_techologies'] = 'Silahlar: %d %% Kalkanlar: %d %% Zırh: %d %% ';
$LNG['sys_attack_defender_pos'] = "Savunan";
$LNG['sys_ship_type'] = "Gemi Tipi";
$LNG['sys_ship_count'] = "Adet";
$LNG['sys_ship_weapon'] = "Silahlar";
$LNG['sys_ship_shield'] = "Kalkanlar";
$LNG['sys_ship_armour'] = "Zırh";
$LNG['sys_destroyed'] = "yok edildi";
$LNG['fleet_attack_1'] = "Saldırı filosunun aynı anda tüm gücüyle ateş halinde yararlanabileceği atış gücü";
$LNG['fleet_attack_2'] = ". Savunma kalkanlarının reflekte ettiği zarar puanı";
$LNG['fleet_defs_1'] = "Savunan filonun aynı anda tüm gücüyle ateş halinde yararlanabileceği, yani";
$LNG['fleet_defs_2'] = "Saldıranın savunma kalkanlarının reflekte ettiği zarar puanı:";
$LNG['damage'] = "zarar puanı.";
$LNG['sys_attacker_won'] = "Savaşı saldıran taraf kazandı!";
$LNG['sys_defender_won'] = "Savaşı savunan taraf kazandı!";
$LNG['sys_both_won'] = "Savaşı Kazanan Olmadı Filolar geldikleri gezegene geri dönüyorlar! ";
$LNG['sys_stolen_resources'] = "Ele geçiriliyor";
$LNG['sys_and'] = "ve";
$LNG['sys_mess_tower'] = "Filo Raporu";
$LNG['sys_mess_attack_report'] = "Savaş Raporu";
$LNG['sys_spy_fleet'] = "Filo";
$LNG['sys_spy_defenses'] = "Savunma";
$LNG['sys_mess_qg'] = "Kontrol Kulesi";
$LNG['sys_mess_spy_report_moon'] = "(Ay)";
$LNG['sys_mess_spy_report'] = "Casusluk Raporu";
$LNG['sys_mess_head'] = 'Casusluk %s [%d:%d:%d] on %s';
$LNG['sys_mess_spy_lostproba'] = "Casusluğu engelleyebilme şansı :   %d %% ";
$LNG['sys_mess_spy_control'] = "Kontrol Kulesi";
$LNG['sys_mess_spy_activity'] = "Casusluk Raporu";
$LNG['sys_mess_spy_ennemyfleet'] = "Yabancı gezegeninden";
$LNG['sys_mess_spy_seen_at'] = "ait filo su gezegeninin Yakınlarında ";
$LNG['sys_mess_spy_destroyed'] = '<font color="red">Casus sondanız ile bağlantı kurulamıyor! </font>';
$LNG['sys_adress_planet'] = '[%s:%s:%s]';

$LNG['sys_stat_mess_stay'] = 'Filo Konuşlandırma';
$LNG['sys_stat_mess'] = 'Filolarınız gezegene ulaştı %s ve aktarılıyor %s %s, %s %s ve %s %s.';

$LNG['sys_colo_mess_from'] = "Kolonileştirmek";
$LNG['sys_colo_mess_report'] = "Kolonileştirme raporu";
$LNG['sys_colo_defaultname'] = "Koloni";
$LNG['sys_colo_notech'] = 'Filolarınız kolonileştirme işlemi için %s koordinatlarına ulaştı. Ancak Kaşifler bu yörüngenin kullanılabilir olmadığına karar verdiler. Hayal kırıklığı ile geri dönüyorlar...';
$LNG['sys_colo_arrival'] = "";
$LNG['sys_colo_maxcolo'] = 'Filolarından biri %s koordinatlarına ulaştı. En fazla %d gezegenin olabileceği için kolonileştirme mümkün değil. ';
$LNG['sys_colo_allisok'] = "Filolarınız kolonileştirme işlemi  için %s koordinatlarına ulaştı! İmparatorluğunuzun yeni gezegeni oluşturuluyor...";
$LNG['sys_colo_badpos'] = "Filolarınız kolonileştirme işlemi  için %s koordinatlarına ulaştı. Ancak kaşifler bu yörüngenin kullanılabilir olmadığına karar verdiler. Hayal kırıklığı ile geri dönüyorlar...  ";
$LNG['sys_colo_notfree'] = "Filolarınız kolonileştirme işlemi  için %s koordinatlarına ulaştı. Ancak mevcut gezegende zaten mevcut kolonileştirme işlemi olduğunu görüp büyük bir moral bozukluğu ile geldikleri gezegene geri dönüyorlar.";

$LNG['sys_expe_report'] = "Keşif Raporu";
$LNG['sys_recy_report'] = "Geri Dönüşüm Raporu";
$LNG['sys_expe_found_ships_nothing'] = 'Gemi bulunamadı.';
$LNG['sys_expe_blackholl_1'] = "Keşif filonuz kara deliğe yakalandı ve kara delik filonuzun bir kısmını içine çekti. Malesef kaybolan filo ile irtibat kesildi.! ";
$LNG['sys_expe_blackholl_2'] = "Keşif ekibiniz belirledigi bölgeye hareket etti fakat hiç yolunda gitmeyen şeyler vardı. Ne olduğu tam saptanamayan nedenlerden dolayı filolarınızdan haber alınamıyor!";
$LNG['sys_expe_found_goods'] = "Keşif bölgesinde gözden uzak bir yerde işlenmeye değer madenler buldular, keşifte bulunan madenler  %s %s, %s %s ve %s %s toplayıp gezegenine getirdiler<br> Komutanın seyir defterinden : İnanın bu kaynaklar tekrar görülemeyecek kadar çoktu, ancak yeterli kapasitemiz yoktu :( teknisyenler kitaplarını bile orada bıraktılar, hatta ben ufak şişe rakımı bile orada bırakmak zorunda kaldım .";
$LNG['sys_expe_found_ships'] = "Keşif filonuz bazı terkedilmiş uzay gemileri buldu.<br> Komutanın seyir defterinden : Gemiler neredeyse hiç kullanılmamış, hangi akla hizmet bu gemileri bırakıp gitmişler çözemedim!.<br>: ";
$LNG['sys_expe_back_home'] = "Filonuz keşif görevinden geri döndü. ";
$LNG['sys_expe_found_ress_1_1'] = 'Keşif filonuz ufak tefek gök cisimleri buldu. Kaptan Yahya bunlardan bazı madenler elde edebilecegini düşünüyor.  ';
$LNG['sys_expe_found_ress_1_2'] = 'Bazı ufak gezegenler gördük ve bunlarda çok rahat bir şekilde maden elde ettik .';
$LNG['sys_expe_found_ress_1_3'] = 'Keşif filon çok eski bir savaştan kalma gemi enkazlarına rastladı. Bazı parçalar kurtarılıp geri dönüştürülebildi.';
$LNG['sys_expe_found_ress_1_4'] = 'Keşif Filonuz bir radyoaktif ve yüksek atmosfer asteroit toksit kirlenmesine rastladı. Ancak taramalar bu asteroidin kaynak olarak zengin olduğunu göstermiştir. Oto gemiyi kullarak maden elde etmeye çalıştık. ';
$LNG['sys_expe_found_ress_2_1'] = 'Keşif filonuz antik bir nakliye filosu buldu. Konvoy tamamen dolu gibi ama madenlerin çoğu tahrip olmuş. Kurtabildiklerimizi alıp dönüyoruz. ';
$LNG['sys_expe_found_ress_2_2'] = 'Bataklık ve karanlığın hüküm sürdüğü bir gezegene indik. Gezegeni tam tarayamasakda bazı kolayca erişilebilir madenler bulduk.';
$LNG['sys_expe_found_ress_2_3'] = 'Küçük bir askeri olmayan konvoyla karşılaştık. Acil olarak ilaç ve yiyecek ihtiyaçları olduğunu söylediler. Bizde onlara biz Kızılay değiliz dedik ve maden karşılığı istediklerini verdik.';
$LNG['sys_expe_found_ress_3_1'] = 'Keşif filon biraz utangaç bir alien ırkına rastlıyor. Açıkçası bu kadar çekingen alien ile de ilk kez karşılaşıyorsun ve seninkiler de olayları yavaştan alıyorlar. Bir süre iletişim kurduktan sonra, aralarından bir temsilciyi değiş tokuş edilebilecek mallarla dünyana göndermeyi öneriyorlar.';
$LNG['sys_expe_found_ress_3_2'] = 'Kendi atmosferine sahip ufak bir Ay`da, keşif filon yüksek miktarda işlenmemiş hammadde istifi buldu. Ay üzerinde çalışan Mürettebat hala bu doğal hazineleri kaldırıp, yüklemeye çalışıyor.';
$LNG['sys_expe_found_dm_1_1'] = 'Keşif filonuz uzayın derinliklerinde eğlence düşkünü magandalarla karşılaştı. Filo komutanını seyir defteri; 1 şişe şarap karşılığı aralarında eğlenmemize müsaade ettiler.ooo oda ne bizim öküzgözü şarabımız çok hoşlarına gitmiş.onlarda bize karanlık madde hediye ettiler.saat baya geç oldu.personelde yeterince alkol aldılar.radara yakalanmadan biran önce ana vatana dönmeliyiz..';
$LNG['sys_expe_found_dm_1_2'] = 'Küçük bir geminin güvertesinde garip bir yaratıkla karşılaştık. Bu yaratık bizlere oldukça nazik davrandı ve bir kaç basit matematik formülü karşılığında bir koli karanlık madde hediye etti, biz de anlamadık?';
$LNG['sys_expe_found_dm_1_3'] = 'Keşif Ekibiniz hiper uzay teknolojisi ile derin dehlizlerden Karanlık Madde elde etmeye çalıştı. ';
$LNG['sys_expe_found_dm_1_4'] = 'Keşif Ekibiniz araştırmalarına devam ederken Savaşların yaşandığı bir bir alanda hayalet bir gemi keşfetti. Burada ne yaşandığına dair notlar bulduk. Ve ani bir heyecan yaşayarak gemi deposunda karanlık madde bulduk. ';
$LNG['sys_expe_found_dm_1_5'] = 'Keşif ekibimiz bazı garip sinyaller aldı. Bu sinyalleri takip edip bir asteroide ulaştık. Teknisyenlerimiz bu asteroidden karanlık madde elde etmeyi başardılar. ';
$LNG['sys_expe_found_dm_2_1'] = 'Keşif ekibimiz daha önce görmediğimiz bazı yaratıklarla karşılaştı. Bunlar dost canlısı çıktılar. Onlara Türk bayrağı hediye ettik. Onlarda karşılık olarak bize karanlık madde verdiler.';
$LNG['sys_expe_found_dm_2_2'] = 'Keşif ekibimiz ölen bir yıldızdan karanlık madde elde etmeyi başardılar. ';
$LNG['sys_expe_found_dm_2_3'] = 'Keşif Ekibiniz araştırmalarına devam ederken Savaşların yaşandığı bir bir alanda hayalet bir gemi keşfetti. Burada ne yaşandığına dair notlar bulduk. Ve ani bir heyecan yaşayarak gemi deposunda karanlık madde bulduk. ';
$LNG['sys_expe_found_dm_3_1'] = 'Keşif ekibimiz bazı garip sinyalleri takip etti Ve bir kolonda az miktarda karanlık madde ile karşılaştı. Mürettebatımız karanlık maddeleri ayıklıyor. ';
$LNG['sys_expe_found_dm_3_2'] = 'Keşif ekibimiz garip bir spektral fenomen raporladı. Kalkanları oluşturan karanlık maddenin üretiminin durduğu ve çalıştırılması için uğraşıldığı belirtildi.';
$LNG['sys_expe_found_ships_1_1'] = 'Keşif ekibimiz enerjiye dayalı tershane üretim merkezine geldi. Bazı gemiler halen üretim aşamasında ve biz bu araçları buradan kaçırmaya çalışıyoruz';
$LNG['sys_expe_found_ships_1_2'] = 'Keşif ekibimiz bir yıldız kalesi ile karşılaştı.. Kalede bir kaç damar hangar tespit edildi. Teknisyenlerimizin bazıları onu tamir edebilir.';
$LNG['sys_expe_found_ships_1_3'] = 'Keşif ekibimiz muhtemelen halen devam eden bir savaştan geriye kalmış bir gezegen buldu. Yörüngede bir çok batık gemi bulunuyor. Teknisyenlerimiz bazılarını onarmaya çalışıyor. Belki o zaman burada ne olduğu hakkında daha fazla bilgi edinebiliriz.';
$LNG['sys_expe_found_ships_1_4'] = 'Keşif ekibin terkedilmiş yıldız kalesi buldu. Kalede kimse yaşamıyor ama içinde hala birkaç gemi var. Geriye bu gemilerin çalışır durumda olup olmadığını anlamak kalıyor.';
$LNG['sys_expe_found_ships_2_1'] = 'Keşif filonun dikkatini bir gezegen çekiyor. Çok büyük ışıklandırma sistemlerine sahip gezegen mürettebatı huzursuzlandırıyor. Kaptanın endişeli de olsa yaklaşma emri veriyor. Gezegene iniş yapıldığında mürettebatın teknolojisi gelişmiş bir alien ırkına rastlıyor. Bir tersane görevlisi kullanmadıkları birkaç gemiyi hediye etmeyi teklif ediyor.';
$LNG['sys_expe_found_ships_2_2'] = 'Bir önceki keşif filosunun kalıntısına ulaştık! Bu kalıntılar içinde işimize yarayacak gemi olup olmadığına karar vermeye çalışıyoruz.';
$LNG['sys_expe_found_ships_3_1'] = 'Keşif ekibin terkedilmiş yıldız kalesi buldu. Kalede kimse yaşamıyor ama içinde hala birkaç gemi var. Geriye bu gemilerin çalışır durumda olup olmadığını anlamak kalıyor.';
$LNG['sys_expe_found_ships_3_2'] = 'İçinde zamaninda gelişmiş bir uygarlık barındırmış olan bir gezegen bulduk. Koca gezegende geriye sadece uzaydan da görebilen devasa bir uzay gemisi istasyonu kalmış. Pilot ve uzmanlarımız gezegene gidip bu uzay gemisi istasyonunda işimize yarayabilecek gemi olup olmadığını kontrol edecekler.';
$LNG['sys_expe_lost_fleet_1'] = 'Keşif ekibimize bir şey oldu efendim! Bir telsiz mesajı bırakmışlar: Bu da ne böyle ! Zzzrrt Aman Tanrım! Krrrzzzzt zrrrtrzt Yardım Edinnnnn !! krgzzzz Krzzzzzzzztzzzz benziyor ... ';
$LNG['sys_expe_lost_fleet_2'] = 'Keşif filosundan son aldığımız bilgilere göre, çok güzel görünen bir karadeliği daha yakından görmek istedikleri idi..';
$LNG['sys_expe_lost_fleet_3'] = 'Efendim bu duyacaklarınıza inanmayacaksınız! Süper bir gezegen bulduk, gemiyi ağzına kadar maden ve karanlık madde ile doldurduk. Hakettiğimizi düşünerek eğlenmeye başladık. Hepimiz deliler gibi sarhoş olmuşuz. Sabah kalktığımızda ne görelim. Bizim filonun yerinde yeller esiyor. Sadece bir not : Madenler, Karanlık madde ve gemiler için teşekkürler. Dost bir filo mürettebatı geri getiriyor. ';
$LNG['sys_expe_lost_fleet_4'] = 'Keşif ekibi hazırlıksız durumda keşfe yollandı. Bilim adamlarımız halen şaşkın ancak Tüm ekip yok olacak gibi görünüyor... ';
$LNG['sys_expe_time_fast_1'] = 'Keşif ekibimiz yolda dost bir filo ile karşılaştı. Yeni buldukları bir yakıtı bizle paylaştılar. Bu yeni yakıt bizi normalden hızlı götürüyor. Eve erken dönüyoruz.';
$LNG['sys_expe_time_fast_2'] = 'Rota kaptanının hastalanması sonucu, rota idaresini 2. rota kaptanı aldı. Belki inanmayacaksınız ama yaptığı değişik hiper uzay hesapları ve rota sayesinden beklenenden erken döneceğiz. ';
$LNG['sys_expe_time_fast_3'] = 'Geminin yeni komutanı oldukça cesur çıktı, cesur olmasının yanı sıra bir o kadar da yetenekli olduğunu iddia edebiliriz. Tam oturmamış bir solucan deliği bulup kullanarak, filonun eve geri dönüşünü hızlandırdı! Her ne kadar filo erken dönmüş olsa da, bu keşif sonunda herhangi bir bulgu bulunamadığı gerçeğini değiştirmiyor. ';
$LNG['sys_expe_time_slow_1'] = 'Bilinmeyen bir nedenden dolayı keşif ekibinin atlama işlemi hata ile sonuçlandı. Neredeyse bir güneşin içinde yok olunuyordu. Neyse ki bu bilinen bir sistem ama karaya dönmek uzun zaman alacak gibi görünüyor.';
$LNG['sys_expe_time_slow_2'] = 'Kırmızı dev rüzgarı nedeniyle atlama bozuldu. Bunun dışında herhangi bir keşif hatası yok. Ancak Yıldızlar arasında boşluk mevcut. Bu bizi yavaşlatacaktır.Kırmızı dev rüzgarı ilk defa duyuyorum ';
$LNG['sys_expe_time_slow_3'] = 'Efendim hiç bir şey bulamadık, hiç bir şey, ekibin morali bozuk, biz biraz bi yerde duraklayıp demleneceğiz. Beklenenden biraz daha geç geleceğiz';
$LNG['sys_expe_time_slow_4'] = 'Garip bir radyoaktif serpinti güneş sistemindeyken keşif filosunu felç etti. Asıl garip olan filo sistemlerimize olan virüs etkisi oldu. Bu durum zaman malesef ki zaman kaybı.';
$LNG['sys_expe_time_slow_5'] = 'Yeni navigasyon modülü büyük bir başarısızlıkla sonuçlandı. Keşif ekibi yanlış bir yola girdi. Hatta tüm deuterium gereksiz yere atlama için harcandı. Şimdi hayal kırıklığı ile geri dönülüyor. Bu durum biraz zaman alabilir';
$LNG['sys_expe_time_slow_6'] = 'Kırmızı devin yıldız rüzgarı yüzünden keşif filonun sıçraması o derece etkileniyor ki, geri dönüşün sadece hesaplanması bile inanılmaz zaman alıyor. Ayrıca keşfin yapıldığı yerde yıldızlar arasındaki boşluktan başka bir şey yoktu. ';
$LNG['sys_expe_nothing_1'] = 'Keşif filon Süpernovanın çok güzel resimlerini çekmiş ama bunun haricinde önemli bir keşifte bulunamadı. Yine de moralini bozma, en azından bu resimler  Evrenin En İyi Resimleri Yarışmasında başarılı olacaktır. ';
$LNG['sys_expe_nothing_2'] = 'Saf ve enerjik yaşamlar ve malzeme umudu ile keşiflere başlanmıştı. Ancak deuterium sıkıntısı bu durumun kötüleşmesini sağladı ve keşif görevi iptal edildi. ';
$LNG['sys_expe_nothing_3'] = 'Galiba kaptanın doğumgününün bu bilinmedik gezegende kutlanması hiç iyi bir fikir değildi. Garip bir hastalık ve beraberinde getirdiği ağır ateş yüzünden mürettebatatın yarısı yorgan döşek hastahanede yatıyor. Bu sorun yüzünden keşif de başarısızlıkla yarıda kesilmek zorunda kaldı. ';
$LNG['sys_expe_nothing_4'] = 'Korsanlarıyla ünlü bir sisteme giriş yapan mürettebatın çıkan bir tartışma sonucu bir korsan gemisi kaptanından dayak yedi. Sağlık her şeyden önce geldiği için keşif yarıda kesilmek zorunda kaldı. Bu keşiften de elin boş dönüyorsun.';
$LNG['sys_expe_nothing_5'] = 'Eh, en azından şimdi herkes 5. sınıftan kırmızı anemalının gemi sistemleri üzerindeki garip etkilerinin yani sıra mürettebat üzerinde de olumsuz psikolojik etkileri olduğunu biliyor. Bu keşif sonucunda başka bir şey de öğrenilemedi!';
$LNG['sys_expe_nothing_6'] = 'Keşif filon bir şekilde nötron yıldızlarından birinin merkez çekim kuvvetinin yakınlarına girdi. Bu çekim kuvvetinden çıkması kolay olmadı, kendini ancak ağır bir mücadelenin sonucunda kurtarabildi. Tabii bu mücadele sırasında ekstra deuterium tüketimi zorunluydu ve dolayısıyla filon verilen görevi yerine getiremeden, yakıt yetersizliği sebebiyle erkenden eve dönmek zorunda kaldı. ';
$LNG['sys_expe_nothing_7'] = 'Keşif filon acil durum sinyali yakaladı! Sinyali gönderen, yakınındaki gezegenin çekim gücünden çıkamayan dev bir nakliye gemisiydi. Başarılı bir kurtarma operasyonundan sonra nakliye gemisinin kaptanı kurtarıcıları onuruna bir şölen düzenleyip, isimlerini özel müşteri defterine ekledi.';
$LNG['sys_expe_nothing_8'] = 'Bu keşif seni kelimenin tam anlamıyla evrenin boşluklarıyla tanıştırdı. Boşluk dışında hiç bir şeye rastlamadın, ne küçük bir gezegen ne bir göktaşı ne bir tanecik...hiçbir şey! ';
$LNG['sys_expe_nothing_9'] = 'Evrenin tüm yönbulma sistemleri garip bir bilgisayar virüsü yüzünden ağır sorunlar yaşadılar. Bunun sonucunda gönderilen keşif filosu tüm süre boyunca kendi etrafında turlamış ve dönüp dolaşıp aynı yere gelmiş. Herhalde bu keşif yolculuğunun olumlu bir katkısı olmadığını bir daha söylemem gerekmiyor.';
$LNG['sys_expe_attack_1_1_1'] = 'Filo Komutanı Bildiriyor : Keşif filolarımız Griler ırkı ve onun gemileri ile karşılaştı. Onlar kayıtsız şartsız filomuzu teslim etmeyi talep ettiler. Lütfen ciddi olun. Onlar bizim gemilerimizi alamazlar efendim. Savaşmamız gerek.';
$LNG['sys_expe_attack_1_1_2'] = 'İlkel bir barbar kabilesi filomuza saldırdı. Ama endişe edecek bir şey yok, ilkel silahları ile hiçbir zarar veremediler. karşı ateş açma ihtiyacı bile hissetmedik.';
$LNG['sys_expe_attack_1_1_3'] = 'Sarhoş uzay korsanlarına ait olduğunu düşündüğümüz bazı sinyaller yakaladık. Görünüşe göre savaşmak zorunda kalacağız.';
$LNG['sys_expe_attack_1_1_4'] = 'Bazı korsanlara karşı savaştık. Çok şükür sayıca bizden çok azlardı.';
$LNG['sys_expe_attack_1_1_5'] = 'Kendine Taksim Korsanları diyen bir gurup koşulsuz olarak teslim olmamımızı istedi. Eğer tehlike arzettiklerini düşünsek ateş açardık ve kendimizi ne kadar iyi savunabildiğimizi görürlerdi..';
$LNG['sys_expe_attack_1_2_1'] = 'Keşif filomuzun onu uzay korsanları tarafından kesildi. Savaşmak zorundayız';
$LNG['sys_expe_attack_1_2_2'] = 'Filomuz bazı uzay korsanları tarafından pusuya düşürüldü. Savaş kaçınılmaz';
$LNG['sys_expe_attack_1_2_3'] = 'Diğer keşif filosundan gelen yardım çağrısı bir tuzakmış. Savaşmak zorundayız';
$LNG['sys_expe_attack_1_3_1'] = 'Yakaladığımız sinyaller meğer bilinmeyen bir türden gelmiyormuş. Bir korsan üssünden geliyormuş. Tabi ki korsanlar bölgelerinde bizi görmekten pek hoşnut olmadılar.';
$LNG['sys_expe_attack_1_3_2'] = 'Bazı korsanlara karşı savaştık. Çok şükür sayıca bizden çok azlardı.';
$LNG['sys_expe_attack_1_3_3'] = 'Keşif Komutanından acil bir mesaj aldık: "Bir cisim yaklaşıyor! Uzay boşluğundan fırlayarak geldiler. Ohh Neyseki sadece lanet uzay korsanlarıymış. Şansımızı denemeliyiz, savaşacağız!';
$LNG['sys_expe_attack_2_1_1'] = 'Tanımlanamayan bir cisim uyarı bile göndermeden filomuza saldırdı.';
$LNG['sys_expe_attack_2_1_2'] = 'Tanımlanamayan bir cisim uyarı bile göndermeden filomuza saldırdı.!';
$LNG['sys_expe_attack_2_1_3'] = 'Filomuz ufak bir savaş filosu tarafından saldırıya uğradı';
$LNG['sys_expe_attack_2_1_4'] = 'Tanımlanamayan bir cisim uyarı bile göndermeden filomuza saldırdı.';
$LNG['sys_expe_attack_2_2_1'] = 'Bilinmeyen bir tür tarafından saldırıya uğradık!';
$LNG['sys_expe_attack_2_2_2'] = 'Sanırım yanlışlıkla bilinmeyen bir uzaylı gurubun bölgesine girdik ve bize pek dostça bakmıyorlar..';
$LNG['sys_expe_attack_2_2_3'] = 'Uzaylı yaratıklarla çok çetin bir savaşa girdik';
$LNG['sys_expe_attack_2_3_1'] = 'Uzaylı yaratıklarla çok çetin bir savaşa girdik';
$LNG['sys_expe_attack_2_3_2'] = 'Büyük bir savaş filosu bize doğru geliyor. Pek dost gözükmüyorlar. Savaşa hazırlansak iyi olur.';
$LNG['sys_expe_attack_2_3_3'] = 'Bizim diplomat, bu yabancı topraklarda uzaylı ırkının dilini telaffuz etmede zorlandı. Şapşal, "Barış!" diyeceğine "Ateş!" dedi.';
$LNG['sys_expe_attackname_1'] = 'Uzay Korsanları';
$LNG['sys_expe_attackname_2'] = 'Uzaylı Yaratıklar';
$LNG['sys_expe_back_home'] = 'Filonuz keşif görevinden geri döndü.<br>Aktarılıyor %s %s, %s %s, %s %s ve %s %s.';
$LNG['sys_expe_back_home_without_dm'] = 'Filonuz keşif görevinden geri döndü.';
$LNG['sys_expe_back_home_with_dm'] = 'Filonuz keşif görevinden geri döndü.<br>(%s)%s bulundu ama ne yazık ki gemi kullanılacak durumda ama değil. <br> %s kurtarıldı.';
$LNG['sys_mess_transport'] = 'Nakliye Raporu';
$LNG['sys_tran_mess_owner'] = 'Filolarınızdan birisi %s %s koordinatına ulaştı. Aktarılan madenler %s %s, %s %s ve %s %s.';
$LNG['sys_tran_mess_user'] = 'Dost Nakliye Filosu %s %s koordinatından %s %s koordinatına ulaşıyor. Getirdiği madenler  %s %s, %s %s ve %s %s.';
$LNG['sys_mess_fleetback'] = 'Geri Dönen Filo';
$LNG['sys_tran_mess_back'] = 'Filolarınızdan biri %s %s.koordinatlarına geri döndü.';
$LNG['sys_recy_gotten'] = 'Filonuz belirtilen koordinatlara ulaştı %s %s ve %s %s geri dönüşüm işleminden sonra gezegeninize getiriliyor. ';
$LNG['sys_gain'] = 'Ele Geçiriliyor';
$LNG['sys_irak_subject'] = 'Roket Saldırısı';
$LNG['sys_irak_no_def'] = 'Gezegende Mevcut Savunma Yok!';
$LNG['sys_irak_no_att'] = 'Bütün roketler yakalayıcılar tarafından imha edildi.';
$LNG['sys_irak_def'] = 'Roketlerinizden %d tanesi yakalandı. Yokedilen Savunma :';
$LNG['sys_irak_mess'] = 'Gezegenler arası (%d) adet roket  %s kordinatından %s kordinatına fırlatıldı  <br><br>';
$LNG['sys_gain'] = 'Ele geçiriliyor';
$LNG['sys_fleet_won'] = 'Saldırı filolarınızdan biri %s %s koordinatlarından geri döndü. Savaş ganimetleri aktarılıyor: %s birim %s, %s birim %s ve %s birim %s. ';
$LNG['sys_lost'] = 'Kayıplar';
$LNG['sys_debris'] = 'Harabe Alanı';
$LNG['sys_destruc_title'] = 'Aşağıdaki filolar Ay Yoketme Savaşında karşılaştılar';
$LNG['sys_mess_destruc_report'] = 'Ay Yoketme Raporu';
$LNG['sys_raport_not_found'] = 'Yanlış rapor kodu';

$LNG['sys_raport_lost_contact'] = 'Saldırıya gönderdiğin filo ile tüm bağlantı kesildi (bunun anlamı filon ilk ateşle yokedildi)';
$LNG['sys_destruc_lune'] = 'Ayın yok olma yüzdesi : %d%% ';
$LNG['sys_destruc_rip'] = 'Filonun imha olma yüzdesi : %d%%';
$LNG['sys_destruc_stop'] = 'Ölüm yıldızların ay yok etme saldırısı sırasında hesaba katılmayan bir sorun çıktı. <br> SAVUNMA GÜÇLERİ <br> Filoların ay üzerindeki savunma filosu tarafından yok edildiler...';
$LNG['sys_destruc_mess1'] = 'Ölüm yıldızının silahları Ay a inanılmaz kuvvetli alternatif bir gravitasyon soku gönderiyorlar ';
$LNG['sys_destruc_echec'] = 've bu soklar birleşince sonunda uyduyu yırtıp atacak inanılmaz bir deprem yaratıyorlar. Ay üzerindeki tüm binalar yok ediliyor ancak bir terslik var. Ölüm yıldızında bir süre sonra sarsılma başlıyor. Filon radar kayıtlarından kayboluyor.<br> Gravitasyonun sok etkisi ölüm yıldızı  ve yanındaki filonu milyonlarca parçalara ayırıyor ..';
$LNG['sys_destruc_reussi'] = 've bu soklar birleşince sonunda uyduyu yırtıp atacak inanılmaz bir deprem yaratıyorlar. Ay üzerindeki tüm binalar yok ediliyor ve filon gezegenine geri dönüyor.';
$LNG['sys_destruc_null'] = 'Ay Yok etme Başarısızlıkla Sonuçlanıyor. Filolar Geldiği Gezegene Geri Dönüyor.';

$LNG['fcp_colony'] = 'Koloni';
$LNG['fl_simulate'] = 'Simülasyon';

$LNG['type_mission_1'] = 'Saldır';
$LNG['type_mission_2'] = 'İttifak Saldırısı';
$LNG['type_mission_3'] = 'Nakliye';
$LNG['type_mission_4'] = 'Konuşlanmak';
$LNG['type_mission_5'] = 'Durmak';
$LNG['type_mission_6'] = 'Casusluk';
$LNG['type_mission_7'] = 'Kolonileştirmek';
$LNG['type_mission_8'] = 'Sokmek';
$LNG['type_mission_9'] = 'Yoketmek';
$LNG['type_mission_11'] = 'Karanlık madde araştırması';
$LNG['type_mission_15'] = 'Keşif Uçuşu';

$LNG['type_planet_short_1'] = 'G';
$LNG['type_planet_short_2'] = 'HA';
$LNG['type_planet_short_3'] = 'A';

$LNG['type_planet_1'] = 'Gezegen';
$LNG['type_planet_2'] = 'Harabe';
$LNG['type_planet_3'] = 'Ay';

$LNG['sys_transfer_mess_owner'] = $LNG['sys_tran_mess_owner'];
$LNG['sys_transfer_mess_user'] = $LNG['sys_tran_mess_user'];

// ---- translations added 2026-12 ----
$LNG['sys_expe_found_ress_logbook_1'] = 'Birinci subayın seyir defterinden: Tüm boş alanı kullandık, ama bulduğumuz hammaddelerin hepsini yine de yanımıza alamadık.';
$LNG['sys_expe_found_ress_logbook_2'] = 'Birinci subayın seyir defterinden: Keşke birkaç nakliye gemimiz daha olsaydı! Şimdi bir sürü hammaddeyi geride bırakmak zorundayız.';
$LNG['sys_expe_found_ress_logbook_3'] = 'Birinci subayın seyir defterinden: Gerçekten ihtiyacımız olmayan her şeyi attık, ama bulunan tüm hammaddeler için yine de yeterli yer açamıyoruz.';
$LNG['sys_expe_found_ress_logbook_4'] = 'Birinci subayın seyir defterinden: Kafeteryayı ve tüm dinlenme salonlarını depoya çevirdik, yine de bulduğumuz tüm hammaddeleri taşıyamıyoruz.';
$LNG['sys_expe_found_ships_logbook_1'] = 'Makine subayının seyir defterinden: Yanımızda birkaç gemi daha getirseydik, bu güzelliklerden bazılarını almak kolay olurdu!';
$LNG['sys_expe_found_ships_logbook_2'] = 'Makine subayının seyir defterinden: Ne yazık ki görevimizde keşfettiğimiz tüm gemileri geri getirecek kapasitemiz yoktu.';
$LNG['sys_expe_found_ships_logbook_3'] = 'Makine subayının seyir defterinden: Maalesef bulunan tüm gemileri geri getirmek için yeterli kapasitemiz yok.';
$LNG['sys_expe_depleted_not_1'] = 'İletişim subayının seyir defterinden: Evrenin bu bölümü henüz keşfedilmemiş gibi görünüyor.';
$LNG['sys_expe_depleted_not_2'] = 'İletişim subayının seyir defterinden: Keşfedilmemiş bir sektörde seyahat eden ilk kişiler olmak harika bir duygu.';
$LNG['sys_expe_depleted_min_1'] = 'İletişim subayının seyir defterinden: Galaksinin bu bölümüne daha önce hiçbir insan gelmemiş gibi görünüyor.';
$LNG['sys_expe_depleted_min_2'] = 'İletişim subayının seyir defterinden: Eski uzay gemilerinin enkazını bulduk. Buraya ilk gelen biz değiliz.';
$LNG['sys_expe_depleted_min_3'] = 'İletişim subayının seyir defterine ek: Başka bir keşif filosuyla neredeyse çarpışıyorduk. Burada başkalarının da olabileceğine inanmazdım.';
$LNG['sys_expe_depleted_med_1'] = 'İletişim subayının seyir defterinden: Bölgede birden fazla keşif filosunun bulunduğuna dair kanıtlar bulduk. Eve dönüyoruz.';
$LNG['sys_expe_depleted_med_2'] = 'İletişim subayının seyir defterinden: Bu sektördeki diğer bazı keşif filolarıyla dostane telsiz teması kurduk.';
$LNG['sys_expe_depleted_med_3'] = 'İletişim subayının seyir defterinden: Görevin tamamlanmasını, aynı sektörde yol alan başka bir keşif filosunun mürettebatıyla kutladık. Onların da bildirecek yeni bir şeyi yok.';
$LNG['sys_expe_depleted_max_1'] = 'İletişim subayının seyir defterinden: Tehlike hissetseydik, burada uçan diğer tüm keşif filolarıyla birlikte geri dönebilirdik.';
$LNG['sys_expe_depleted_max_2'] = 'İletişim subayının seyir defterinden: Böyle devam ederse, bu trafiği yönetmek için seyir şamandıraları yerleştirmemiz gerekecek.';
$LNG['sys_expe_depleted_max_3'] = 'İletişim subayının seyir defteri kaydı: Belki de bir keşif filosu daha göndermek yerine burada bir hediyelik eşya dükkânı açmak daha faydalı olurdu.';
$LNG['sys_trade_mess_back'] = 'Ticaret filolarından biri başarısız olarak %s %s gezegenine geri dönüyor.';
$LNG['type_mission_16'] = 'Ticaret';
$LNG['type_mission_17'] = 'Transfer';
$LNG['sys_report_support'] = 'destek';
$LNG['sys_report_units'] = 'birim';
$LNG['sys_spy_player'] = 'Oyuncu';
$LNG['sys_spy_level'] = 'Seviye';
$LNG['sys_spy_rank'] = 'Sıralama';
$LNG['sys_spy_points'] = 'puan';
$LNG['sys_spy_probes'] = 'Sondaların';
$LNG['sys_spy_tech'] = 'Casusluk tekniği';
$LNG['sys_spy_you'] = 'sen';
$LNG['sys_spy_target'] = 'hedef';
$LNG['sys_spy_by'] = 'Casusluk yapan';
$LNG['sys_spy_probe_count'] = 'sonda';
$LNG['sys_spy_kill_chance'] = 'Düşürülme şansı';
