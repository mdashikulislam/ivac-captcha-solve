<?php
function getLatterCaseLabel($label)
{
    if (!$label){
        return null;
    }
    switch ($label) {
        case "upper":
            return '<span class="badge bg-primary">'.strtoupper($label).'</span>';
            break;
        case "lower":
            return '<span class="badge bg-success">'.strtoupper($label).'</span>';
            break;
        case "number":
            return '<span class="badge bg-info">'.strtoupper($label).'</span>';
            break;
        default:
            return null;
    }
}
