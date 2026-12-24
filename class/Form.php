<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Simpan")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $value = "")
    {
        $this->fields[] = compact("name", "label", "type", "value");
    }

    public function displayForm()
    {
        echo '<form method="post" action="' . e($this->action) . '">';
        foreach ($this->fields as $f) {
            $name = e($f["name"]);
            echo '<label for="' . $name . '">' . e($f["label"]) . '</label>';
            if ($f["type"] === "textarea") {
                echo '<textarea id="' . $name . '" name="' . $name . '" rows="6" required>'
                    . e($f["value"]) . '</textarea>';
            } else {
                echo '<input id="' . $name . '" type="' . e($f["type"]) . '" name="' . $name
                    . '" value="' . e($f["value"]) . '" required>';
            }
        }
        echo '<button type="submit">' . e($this->submit) . '</button>';
        echo '</form>';
    }
}
