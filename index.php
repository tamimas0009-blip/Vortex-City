<?php
header('Content-Type: application/json; charset=utf-8');

$discordLink = 'https://discord.gg/bu9vpkgrY';

$rules = [
    ['code' => 'RDM', 'title' => 'القتل العشوائي', 'desc' => 'يُمنع إطلاق النار أو القتل دون سبب درامي وتهديد واضح مسبق.'],
    ['code' => 'VDM', 'title' => 'الدهس بالمركبات', 'desc' => 'يُمنع استخدام المركبة كسلاح لدهس اللاعبين أو صدمهم عمداً.'],
    ['code' => 'MetaGaming', 'title' => 'معلومات خارج اللعبة', 'desc' => 'يُمنع نقل أي معلومة من بث مباشر أو ديسكورد إلى داخل الرول بلاي.'],
    ['code' => 'FearRP', 'title' => 'تقدير الحياة', 'desc' => 'يجب إظهار الخوف عند التهديد بسلاح وعدم الاستهتار بحياتك.']
];

$heists = [
    ['name' => 'سرقة بقالة', 'criminals' => '1 - 3 مجرمين', 'hostages' => '2 رهائن كحد أقصى', 'police' => '2 عساكر', 'outside' => 'ممنوع'],
    ['name' => 'محل المجوهرات', 'criminals' => '3 - 5 مجرمين', 'hostages' => '3 رهائن كحد أقصى', 'police' => '4 عساكر', 'outside' => 'مسموح (1 خارجي ضمن العدد)'],
    ['name' => 'البنك الصغير (Fleeca)', 'criminals' => '3 - 6 مجرمين', 'hostages' => '4 رهائن كحد أقصى', 'police' => '5 عساكر', 'outside' => 'مسموح (2 خارجي ضمن العدد)'],
    ['name' => 'البنك المركزي (Pacific)', 'criminals' => '6 - 10 مجرمين', 'hostages' => '6 رهائن كحد أقصى', 'police' => '8 عساكر', 'outside' => 'مسموح (3 خارجي ضمن العدد)']
];

$query = mb_strtolower(trim($_GET['q'] ?? ''), 'UTF-8');

if ($query !== '') {
    $rules = array_values(array_filter($rules, function ($rule) use ($query) {
        return str_contains(mb_strtolower($rule['code'], 'UTF-8'), $query)
            || str_contains(mb_strtolower($rule['title'], 'UTF-8'), $query)
            || str_contains(mb_strtolower($rule['desc'], 'UTF-8'), $query);
    }));
}

echo json_encode([
    'server'  => 'Vortex City FiveM RP',
    'discord' => $discordLink,
    'players' => '128 / 128 Players',
    'heists'  => $heists,
    'rules'   => $rules
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);