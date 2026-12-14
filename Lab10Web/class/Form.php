<?php
class Form {
    private $fields = [];
    private $action;
    private $submit = "Submit Form";
    private $jumField = 0;

    public function __construct($action, $submit) {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function displayForm() {
        echo "<form action='" . htmlspecialchars($this->action) . "' method='POST' class='form-modular'>";
        echo "<table width='100%' border='0'>";
        for ($j = 0; $j < count($this->fields); $j++) {
            $type = $this->fields[$j]['type'] ?? 'text';
            $val = htmlspecialchars($this->fields[$j]['value'] ?? '');
            echo "<tr><td align='right' valign='top'>" . htmlspecialchars($this->fields[$j]['label']) . "</td><td>";
            if ($type === 'textarea') {
                echo "<textarea name='" . htmlspecialchars($this->fields[$j]['name']) . "' rows='5' cols='40' required>{$val}</textarea>";
            } else {
                echo "<input type='{$type}' name='" . htmlspecialchars($this->fields[$j]['name']) . "' value='{$val}' required>";
            }
            echo "</td></tr>";
        }
        echo "<tr><td colspan='2'><input type='submit' value='" . htmlspecialchars($this->submit) . "' class='btn btn-primary'></td></tr>";
        echo "</table></form>";
    }

    public function addField($name, $label, $type = 'text', $value = '') {
        $this->fields[$this->jumField]['name'] = $name;
        $this->fields[$this->jumField]['label'] = $label;
        $this->fields[$this->jumField]['type'] = $type;
        $this->fields[$this->jumField]['value'] = $value;
        $this->jumField++;
    }
}
