<?php
?>


<div class="row">
    <aside class="column">
        <div class="side-nav">
            <?= $this->Html->link(__('List of trips'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="trips form content">
            <?= $this->Form->create($trip) ?>
            <fieldset>
                <legend><?= __('Add a new trip to your list') ?></legend>
                <?php
                    echo $this->Form->control('title');
                   // echo $this->Form->control('user_id', ['options' => $users]); //

                    echo $this->Form->control('cities._ids', [
                        'type' => 'select',
                        'multiple' => 'checkbox',
                        'options' => $cities
                    ]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Save')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
