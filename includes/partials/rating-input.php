<?php
/**
 * Star rating picker (radio buttons styled as stars). Expects:
 *   $ratingId     unique prefix for the input ids on this page (e.g. "rate" or "rate-12")
 *   $ratingValue  current rating 1-5, or 0 for none
 * Inputs are printed 5 → 1 inside a flex-row-reverse row, so "checked ~ label" in the CSS
 * lights the chosen star and every lower one.
 */
$ratingValue = (int)($ratingValue ?? 0);
?>
<div class="rating-input flex flex-row-reverse justify-end gap-1" role="radiogroup" aria-label="Rating out of 5 stars">
    <?php for ($s = 5; $s >= 1; $s--): ?>
        <input type="radio" class="sr-only" id="<?= e($ratingId . '-' . $s) ?>" name="rating" value="<?= $s ?>"<?= $ratingValue === $s ? ' checked' : '' ?> required>
        <label for="<?= e($ratingId . '-' . $s) ?>" title="<?= $s ?> star<?= $s === 1 ? '' : 's' ?>"><?= icon('star', 'w-7 h-7') ?><span class="sr-only"><?= $s ?> star<?= $s === 1 ? '' : 's' ?></span></label>
    <?php endfor; ?>
</div>
