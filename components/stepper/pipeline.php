<?php
/**
 * Pipeline demo for the Stepper docs: a deploy that failed, with a Retry button. Runs on timers. Sample content.
 */
$pipeline_steps = [
  ['label' => 'Install packages', 'description' => '412 packages'],
  ['label' => 'Build', 'description' => 'Pages, styles and scripts'],
  [
    'label'        => 'Run tests',
    'description'  => '148 tests',
    'error'        => '2 of 148 tests failed',
    'error_action' => ['label' => 'Retry', 'icon' => 'refresh-cw', 'class' => 'js-pipeline-retry'],
  ],
  ['label' => 'Deploy', 'description' => 'northlight.example'],
];
?>
<div class="grid gap-group js-pipeline">
  <div class="flex items-center justify-between gap-item">
    <p class="text-lg font-semibold text-strong">Deploy to production</p>
    <?php component('button', [
      'label'   => 'Run Again',
      'variant' => 'secondary',
      'size'    => 'sm',
      'class'   => 'js-pipeline-run',
    ]); ?>
  </div>
  <?php component('stepper', [
    'label'   => 'Deploy to production',
    'variant' => 'vertical',
    'current' => 3,
    'steps'   => $pipeline_steps,
  ]); ?>
</div>
<script>
  (() => {
    const pipeline   = document.currentScript.previousElementSibling;
    const stepper    = pipeline.querySelector(".js-stepper");
    const step_count = stepper.querySelectorAll(".js-stepper-item").length;
    const TEST_STEP  = 3;
    const STEP_TIME  = 1500;
    let timer        = 0;

    function set_step(detail) {
      stepper.dispatchEvent(new CustomEvent("stepper-set", { bubbles: true, detail }));
    }

    function run(current, will_fail) {
      clearTimeout(timer);
      if (current > step_count) {
        set_step({ current });
        return;
      }

      set_step({ current, loading: true });
      timer = setTimeout(() => {
        if (will_fail && current === TEST_STEP) set_step({ current, error: "2 of 148 tests failed" });
        else run(current + 1, will_fail);
      }, STEP_TIME);
    }

    pipeline.querySelector(".js-pipeline-run").addEventListener("click", () => run(1, true));
    pipeline.querySelector(".js-pipeline-retry").addEventListener("click", () => run(TEST_STEP, false));
  })();
</script>
