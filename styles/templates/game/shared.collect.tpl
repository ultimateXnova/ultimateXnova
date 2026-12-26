{* opens the window that brings the resources of the other planets here (defence, resources) *}
{if isModuleAvailable($smarty.const.MODULE_COLLECT_MINES)}
<div class="ng-collect">
  <i class="bi bi-box-arrow-in-down ng-collect-icon" aria-hidden="true"></i>
  <span class="ng-collect-text">{$LNG.cm_collect_hint}</span>
  <button class="ng-btn ng-btn-primary" type="button" onclick="Dialog.modal('game.php?page=collectMines', 620)"><i class="bi bi-shield-check" aria-hidden="true"></i> {$LNG.cm_collect_mines_submit}</button>
</div>
{/if}
