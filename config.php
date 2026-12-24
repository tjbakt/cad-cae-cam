<?php
// Все названия: [русское, узбекское]
$lectures = [];
for ($i = 1; $i <= 6; $i++) $lectures[$i] = ["Тема $i", "$i-mavzu"];
$lectures[7] = ['Формирование чертежа в SolidWorks', 'SolidWorks dasturida chizmani shakllantirish'];
$lectures[8] = ['Тема', '-mavzu'];

return [
    'subject'  => ['Системы CAD/CAE/CAM в проектировании технологических процессов',
                   'Texnologik jarayonlarni loyihalashda CAD/CAE/CAM tizimlari'],
    'sections' => [
        'lectures' => ['Лекции', 'Maʼruzalar'],
        'practice' => ['Практические работы', 'Amaliy ishlar'],
        'labs'     => ['Лабораторные работы', 'Laboratoriya ishlari'],
    ],
    'topics'   => ['lectures' => $lectures, 'practice' => [], 'labs' => []],
];
