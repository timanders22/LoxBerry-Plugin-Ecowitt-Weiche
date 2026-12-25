<?php
/** Schaubild der Linie: was gezeigt wird. Zeichnen und Pruefen macht schaubild.php. */
if (!function_exists('ew_config')) {
    $ew_sb_ort = basename(dirname(__DIR__)) === 'plugins' ? dirname(__DIR__, 3) . '/html/plugins/' . basename(__DIR__) : dirname(__DIR__) . '/html';
    require_once $ew_sb_ort . '/ew_lib.php';
}
if (PHP_SAPI !== 'cli' && realpath((string) $_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) { http_response_code(403); exit; }

if (!function_exists('ew_schaubild')) {

/** Die zuletzt gesendeten Messwerte mit Aussage: Thema => array(Zahl, Stellen, Einheit). */
function ew_schaubild_werte(array $letzte)
{
    $aus = array();
    foreach (ew_mqtt_namen() as $e) {
        $t = $e['thema'];
        if ($e['quelle'][0] === 'weiche' || !isset($letzte[$t]) || !is_numeric($letzte[$t]) || (float) $letzte[$t] === (float) $e['fehlwert']) { continue; }
        if (preg_match('/^<v\.([0-9])>\s*(.*)\z/u', $e['einheit'], $m) !== 1) { continue; }
        $aus[$t] = array((float) $letzte[$t], (int) $m[1], $m[2]);
    }
    return $aus;
}

function ew_schaubild()
{
    $L = ew_schaubild_linie();
    $c = ew_config(false);
    if ($c === null) { $c = ew_vorgaben(); }
    $stand = ew_stand_lesen();
    $takt = ew_takt_lesen();
    $lauf = ew_haus_lauf_lesen();
    $jetzt = time();
    $alter = ew_alter($stand, $jetzt);
    $frisch = !empty($stand['ok']) && $alter >= 0 && $alter < EW_VERALTET;
    $quelle = isset($stand['quelle']) ? (string) $stand['quelle'] : '';
    $mqtt = !empty($c['mqtt_ein']);
    $vor = function ($ts) use ($jetzt) { return (int) $ts > 0 ? ew_alter_text($jetzt - (int) $ts) : ew_t('BILD.NIE'); };
    $gilt = function ($ts) use ($jetzt) { return (int) $ts > 0 && $jetzt - (int) $ts < 180; };
    $werte = $mqtt && isset($takt['letzte']) && is_array($takt['letzte']) ? ew_schaubild_werte($takt['letzte']) : array();
    $n = $werte ? count($werte) : 1;
    $einheit = ew_t($werte ? 'BILD.WERTE' : 'BILD.ANTWORT');
    $knoten = array();
    $kanten = array();
    $karten = array();
    $adressen = array_filter(array('primaer' => (string) $c['primaer'], 'ersatz' => (string) $c['ersatz']), 'strlen');
    foreach ($adressen as $k => $a) {
        $traegt = $frisch && $quelle === $k;
        $weg = $k === 'primaer' && !empty($stand['primaer_verworfen']) ? (int) $stand['primaer_verworfen'] : 0;
        $grund = !$traegt && isset($stand['grund'][$k]) && is_string($stand['grund'][$k]) ? $stand['grund'][$k] : '';
        $lage = $traegt ? 'TRAEGT' : ($weg > 0 || $grund !== '' ? 'VERWORFEN' : ($stand ? 'BEREIT' : 'OFFEN'));
        $knoten[] = array('id' => $k, 'name' => ew_t('BILD.K_' . strtoupper($k)), 'platz' => count($adressen) < 2 ? 'links' : ($k === 'primaer' ? 'obenlinks' : 'untenlinks'), 'symbol' => 'station',
            'unter' => ew_t('BILD.L_' . $lage), 'art' => $traegt ? 'gut' : ($lage === 'VERWORFEN' ? 'schlecht' : 'grau'));
        $kanten[] = array('von' => $k, 'nach' => 'weiche', 'wert' => $traegt ? $n : null, 'einheit' => $einheit, 'art' => 'gut');
        $w = array(array(ew_t('BILD.ADRESSE'), $a));
        if ($traegt) { $w[] = array(ew_t('BILD.ZULETZT'), $vor($stand['letzte_gute'])); }
        if ($weg > 0) { $w[] = array(ew_t('BILD.VERWORFEN'), $vor($weg)); }
        if ($grund !== '') { $w[] = array(ew_t('BILD.GRUND'), $grund); }
        $karten[] = array('name' => ew_t('BILD.' . strtoupper($k)), 'text' => ew_t('BILD.L_' . $lage), 'lage' => $traegt ? 'an' : ($lage === 'VERWORFEN' ? 'fehler' : 'aus'), 'werte' => $w);
    }
    if ($adressen) {
        $ziele = array();
        if ($mqtt) {
            $da = isset($takt['ts']) && $gilt($takt['ts']);
            $g = isset($takt['gesendet']) ? (int) $takt['gesendet'] : 0;
            $ziele[] = array('MQTT', (string) $c['mqtt_praefix'], isset($takt['ts']) ? $takt['ts'] : 0, $da && $g > 0 ? $g : null, isset($takt['themen']) && $g < (int) $takt['themen']);
        } else {
            $ziele[] = array(ew_t('BILD.HTTP'), 'live.php', isset($stand['ts']) ? $stand['ts'] : 0, $frisch ? 1 : null, false);
        }
        list($liste) = ew_haus_zuordnung($c);
        $sitzung = isset($lauf['sitzung']) && is_array($lauf['sitzung']) ? $lauf['sitzung'] : array();
        $s_ok = isset($sitzung['lage'], $sitzung['zeit']) && $sitzung['lage'] === 'ok' && $gilt($sitzung['zeit']);
        foreach ($liste as $z) {
            $b = 'haus/' . $z['familie'] . '/' . $z['name'];
            $f = 0;
            foreach (isset($lauf['werte']) && is_array($lauf['werte']) ? $lauf['werte'] : array() as $t => $v) {
                if (strpos((string) $t, $b . '/') === 0 && !in_array(basename((string) $t), array('zeit', 'anbieter'), true) && !in_array((string) $v, array('-999', '-1'), true)) { $f++; }
            }
            $ziele[] = array($b, '', isset($sitzung['zeit']) ? $sitzung['zeit'] : 0, $s_ok && $f > 0 ? $f : null, $sitzung && $sitzung['lage'] !== 'ok');
        }
        $knoten[] = array('id' => 'weiche', 'name' => 'Ecowitt-Weiche', 'platz' => 'mitte', 'symbol' => 'netz', 'unter' => $alter >= 0 ? ew_alter_text($alter) : ew_t('BILD.NIE'), 'art' => $frisch ? 'gut' : 'schlecht');
        foreach ($ziele as $i => $z) {
            $art = $z[4] ? 'schlecht' : ($z[3] === null ? 'grau' : 'gut');
            $knoten[] = array('id' => 'ziel_' . $i, 'name' => $z[1] === '' ? dirname($z[0]) : $z[0], 'platz' => array(86, count($ziele) < 2 ? 50 : 14 + 72 * $i / (count($ziele) - 1)), 'symbol' => $i ? 'haus' : 'geraet', 'unter' => $vor($z[2]), 'art' => $art);
            $kanten[] = array('von' => 'weiche', 'nach' => 'ziel_' . $i, 'wert' => $z[3], 'einheit' => ew_t($mqtt ? 'BILD.WERTE' : 'BILD.ANTWORT'), 'art' => 'gut');
            $karten[] = array('name' => $z[0], 'text' => ew_t($z[4] ? 'BILD.Z_FEHLER' : ($z[3] === null ? 'BILD.Z_STILL' : 'BILD.Z_OK')), 'lage' => $z[4] ? 'fehler' : ($z[3] === null ? 'weg' : 'an'),
                'werte' => array_merge($z[1] === '' ? array(array(ew_t('BILD.GEMELDET'), schaubild_mit($z[3], array('einheit' => ew_t('BILD.WERTE')), $L))) : array(array(ew_t('BILD.ZIEL'), $z[1])), array(array(ew_t('BILD.LIEFERUNG'), $vor($z[2])))));
        }
        $w = array();
        foreach (array('aussentemperatur', 'aussenfeuchte', 'wind', 'boee', 'regen_heute', 'solar', 'uv', 'luftdruck_rel', 'innentemperatur', 'innenfeuchte') as $t) {
            if (isset($werte[$t])) { $w[] = array(ew_t('BILD.W_' . strtoupper($t)), schaubild_mit($werte[$t][0], array('einheit' => $werte[$t][2], 'stellen' => $werte[$t][1]), $L)); }
        }
        if ($w) { array_unshift($karten, array('name' => ew_t('BILD.STATION'), 'text' => $alter >= 0 ? ew_alter_text($alter) : '', 'lage' => $frisch ? 'an' : 'weg', 'werte' => $w)); }
    }
    $bilder = array(array('art' => 'fluss', 'id' => 'weiche', 'titel' => ew_t('BILD.T_WEICHE'), 'knoten' => $knoten, 'kanten' => $kanten, 'leer' => ew_t('BILD.LEER')));
    if ($karten) { $bilder[] = array('art' => 'karten', 'id' => 'karten', 'titel' => ew_t('BILD.T_KARTEN'), 'text' => sprintf(ew_t('BILD.X_WECHSEL'), isset($stand['wechsel']) ? (int) $stand['wechsel'] : 0), 'karten' => $karten); }
    return array('stand' => empty($stand['letzte_gute']) ? null : (int) $stand['letzte_gute'], 'alt_ab' => $mqtt ? 180 : EW_VERALTET, 'teile' => $bilder, 'regler' => array());
}

function ew_schaubild_linie()
{
    static $L = null;
    if ($L !== null) { return $L; }
    $L = array(
        't' => 'ew_t',
        'titel' => 'Ecowitt-Weiche',
        'bild' => 'ew_schaubild',
        'cfg' => function () { $c = ew_config(false); return $c === null ? array() : $c; },
        'speichern' => function ($b) {
            $c = ew_config();
            $c['schaubild'] = $b;
            return ew_config_speichern($c) ? true : ew_t('TEXT.SICH_SCHREIBFEHLER');
        },
    );
    return $L;
}

}
return ew_schaubild_linie();
