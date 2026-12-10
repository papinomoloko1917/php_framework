<?php
$products = [
    [
        'title'       => 'Беспроводные наушники Sony WH-1000XM5',
        'description' => 'Флагманские наушники с активным шумоподавлением, до 30 часов автономной работы и поддержкой Hi-Res Audio.',
    ],
    [
        'title'       => 'Смартфон iPhone 15 Pro 256GB',
        'description' => 'Титановый корпус, чип A17 Pro, камера 48 Мп и поддержка USB-C. Идеальный выбор для тех, кто ценит скорость и качество.',
    ],
    [
        'title'       => 'Ноутбук MacBook Air M3 13"',
        'description' => 'Тонкий и лёгкий ноутбук с чипом M3, до 18 часов работы и дисплеем Liquid Retina. Отлично подходит для работы и учёбы.',
    ],
    [
        'title'       => 'Умные часы Apple Watch Series 9',
        'description' => 'Дисплей Always-On, отслеживание сна, ЭКГ и десятки спортивных режимов. Всегда на связи, всегда в форме.',
    ],
    [
        'title'       => 'Кофемашина De\'Longhi Magnifica S',
        'description' => 'Автоматическая кофемашина с встроенной кофемолкой и капучинатором. Наслаждайтесь эспрессо и капучино дома.',
    ],
    [
        'title'       => 'Робот-пылесос Xiaomi Roborock S8',
        'description' => 'Мощное всасывание 6000 Па, влажная уборка, построение карты и управление со смартфона. Чистота без усилий.',
    ],
    [
        'title'       => 'Телевизор Samsung QLED 55" 4K',
        'description' => 'Квантовые точки, яркие цвета, Smart TV на Tizen и встроенный голосовой помощник. Кинематографическое качество дома.',
    ],
    [
        'title'       => 'Механическая клавиатура Keychron K2',
        'description' => 'Компактная беспроводная клавиатура с подсветкой и переключателями Gateron. Идеальна для программистов и геймеров.',
    ],
    [
        'title'       => 'Фотоаппарат Canon EOS R50 Kit',
        'description' => 'Беззеркальная камера с матрицей APS-C 24 Мп, 4K-видео и объективом 18-45 мм. Лёгкий старт в фотографии.',
    ],
    [
        'title'       => 'Портативная колонка JBL Charge 5',
        'description' => 'Мощный звук, защита от воды и пыли по стандарту IP67, до 20 часов работы и встроенный powerbank.',
    ],
];
?>
<div class="row row-cols-1 md:row-cols-4 g-4">
    <?php
    foreach ($products as $product) {
    ?>
        <div class="col pt-5">
            <div class="card h-100">
                <img src="../../images/placeholder.png" class="card-img-top" alt="placeholder">
                <div class="card-body">
                    <h4 class="card-title"><?= $product['title']; ?></h4>
                    <p class="card-text"><?= $product['description'] ?></p>
                </div>
            </div>
        </div>
    <?php
    };
    ?>
</div>