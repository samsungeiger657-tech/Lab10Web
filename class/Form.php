<?php
class Form {
    private $fields=[]; private $action; private $submit;
    public function __construct($action='', $submit='Submit Form') { $this->action=$action; $this->submit=$submit; }
    public function addField($name,$label,$type='text',$options=[],$required=false,$default='') {
        $allowed=['text','date','email','password','textarea','select','radio','checkbox'];
        if (!in_array($type,$allowed,true)) $type='text';
        $this->fields[]=['name'=>$name,'label'=>$label,'type'=>$type,'options'=>$options,'required'=>$required,'default'=>$default];
    }
    private function e($v) { return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8'); }
    public function displayForm($values=[]) {
        echo '<form action="'.$this->e($this->action).'" method="post"><table>';
        foreach($this->fields as $f) {
            $n=$this->e($f['name']); $val=$values[$f['name']] ?? $f['default'];
            echo '<tr><td><label for="'.$n.'">'.$this->e($f['label']).'</label></td><td>';
            $req=$f['required']?' required':'';
            switch($f['type']) {
                case 'textarea': echo '<textarea id="'.$n.'" name="'.$n.'" rows="4"'.$req.'>'.$this->e($val).'</textarea>'; break;
                case 'select':
                    echo '<select id="'.$n.'" name="'.$n.'"'.$req.'>';
                    foreach($f['options'] as $v=>$label) echo '<option value="'.$this->e($v).'"'.((string)$val===(string)$v?' selected':'').'>'.$this->e($label).'</option>';
                    echo '</select>'; break;
                case 'radio':
                    foreach($f['options'] as $v=>$label) echo '<label><input type="radio" name="'.$n.'" value="'.$this->e($v).'"'.((string)$val===(string)$v?' checked':'').$req.'> '.$this->e($label).'</label> ';
                    break;
                case 'checkbox':
                    $vals=is_array($val)?$val:[];
                    foreach($f['options'] as $v=>$label) echo '<label><input type="checkbox" name="'.$n.'[]" value="'.$this->e($v).'"'.(in_array((string)$v,array_map('strval',$vals),true)?' checked':'').'> '.$this->e($label).'</label> ';
                    break;
                default: echo '<input id="'.$n.'" type="'.$this->e($f['type']).'" name="'.$n.'" value="'.$this->e($val).'"'.$req.'>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">'.$this->e($this->submit).'</button></td></tr></table></form>';
    }
}
