<?php

use Freekattema\Wp\Components\Component;

final class Contact extends Component {
    function get_template(): string
    {
        return __DIR__ . '/Contact.template.php';
    }
}
