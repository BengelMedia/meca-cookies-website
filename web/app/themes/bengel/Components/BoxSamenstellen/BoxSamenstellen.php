<?php

use Freekattema\Wp\Components\Component;

final class BoxSamenstellen extends Component {
    function get_template(): string
    {
        return __DIR__ . '/BoxSamenstellen.template.php';
    }
}
