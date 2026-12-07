<?php

use Freekattema\Wp\Components\Component;

final class TekstAfbeelding extends Component {
    function get_template(): string
    {
        return __DIR__ . '/TekstAfbeelding.template.php';
    }
}
