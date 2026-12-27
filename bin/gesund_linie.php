<?php
/* Angaben fuer den Healthcheck (bin/healthcheck, gesund.php). */
return array(
    'name' => 'Ecowitt-Weiche',
    'bibliothek' => 'html/ew_lib.php',
    'lage' => 'ew_gesund_lage',
    'takt' => array('cron.01min'),
    'konfig' => array('ecowitt.json' => '.backup.json'),
);
