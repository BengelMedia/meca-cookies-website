<?php

use Freekattema\Wp\Components\ComponentData;

$product = ComponentData::data()->get('product');
$aantal = $product instanceof WC_Product ? meca_box_aantal($product) : 0;
$smaken = meca_box_smaken();

if (!$aantal || !$smaken) {
    return;
}
$keuze = meca_box_keuze_uit_verzoek();
$gekozen = array_sum($keuze);
$teksten = [
    'teller' => meca_tekst('box', 'teller', ['{aantal}' => $aantal]),
    'over' => meca_tekst('box', 'over'),
    'vol' => meca_tekst('box', 'vol'),
];
?>

<fieldset class="BoxSamenstellen" data-aantal="<?= esc_attr($aantal) ?>" data-teller="<?= esc_attr($teksten['teller']) ?>" data-over="<?= esc_attr($teksten['over']) ?>" data-vol="<?= esc_attr($teksten['vol']) ?>">
    <legend class="box-titel"><?= esc_html(meca_tekst('box', 'titel', ['{aantal}' => $aantal])) ?></legend>

    <div class="box-status" aria-live="polite">
        <span class="box-teller"><?= esc_html(strtr($teksten['teller'], ['{gekozen}' => $gekozen])) ?></span>
        <span class="box-hint"><?= esc_html($gekozen === $aantal ? $teksten['vol'] : strtr($teksten['over'], ['{over}' => $aantal - $gekozen])) ?></span>
    </div>
    <div class="box-voortgang" aria-hidden="true"><span style="width: <?= esc_attr(min(100, $gekozen / $aantal * 100)) ?>%"></span></div>

    <ul class="box-smaken">
        <?php foreach ($smaken as $smaak) {
            $naam = $smaak->get_name();
            $veld = 'box-smaak-' . $smaak->get_id();
        ?>
            <li class="box-smaak<?= meca_kleur_klasse($smaak->get_id()) ?>">
                <span class="box-smaak-afbeelding"><?= $smaak->get_image('thumbnail', ['alt' => '']) ?></span>
                <label class="box-smaak-naam" for="<?= esc_attr($veld) ?>"><?= esc_html($naam) ?></label>
                <span class="box-smaak-aantal">
                    <button type="button" class="aantal-knop aantal-min" aria-label="<?= esc_attr(meca_tekst('productpagina', 'minder') . ': ' . $naam) ?>"><i class="fa-solid fa-minus" aria-hidden="true"></i></button>
                    <input type="number" id="<?= esc_attr($veld) ?>" name="box_smaken[<?= esc_attr($smaak->get_id()) ?>]" value="<?= esc_attr($keuze[$smaak->get_id()] ?? 0) ?>" min="0" max="<?= esc_attr($aantal) ?>" step="1" inputmode="numeric">
                    <button type="button" class="aantal-knop aantal-plus" aria-label="<?= esc_attr(meca_tekst('productpagina', 'meer') . ': ' . $naam) ?>"><i class="fa-solid fa-plus" aria-hidden="true"></i></button>
                </span>
            </li>
        <?php } ?>
    </ul>
</fieldset>
