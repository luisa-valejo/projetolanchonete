<?php
$lanches = [
    [
        "nome" => "Burger Supreme",
        "foto" => "https://images.unsplash.com/photo-1568901346375-23c9450c58cd",
        "preco" => "32,90",
        "descricao" => "Hambúrguer artesanal com cheddar e molho especial"
    ],
    [
        "nome" => "Cheese Bacon",
        "foto" => "https://img.freepik.com/fotos-gratis/um-delicioso-cheeseburger-grelhado-com-bacon_23-2151985471.jpg?semt=ais_hybrid&w=740&q=80",
        "preco" => "29,90",
        "descricao" => "Pão brioche, bacon crocante e queijo cheddar"
    ],
    [
        "nome" => "Double Smash",
        "foto" => "https://images.unsplash.com/photo-1571091718767-18b5b1457add",
        "preco" => "35,90",
        "descricao" => "Dois hambúrgueres smash com queijo derretido"
    ]
];

$acompanhamentos = [
    [
        "nome" => "Batata Premium",
        "foto" => "https://img.cdndsgni.com/preview/11098330.jpg",
        "preco" => "14,90",
        "descricao" => "Batata crocante com tempero especial"
    ],
    [
        "nome" => "Onion Rings",
        "foto" => "https://smokinandgrillinwitab.com/wp-content/uploads/2025/02/iStock-2188707691-scaled.jpg",
        "preco" => "18,90",
        "descricao" => "Anéis de cebola empanados e crocantes"
    ],
    [
        "nome" => "Nuggets",
        "foto" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQf5O2gvMT9utk_i_FWKU4zXaB3CbHDJTKHXw&s",
        "preco" => "16,90",
        "descricao" => "Nuggets dourados e super crocantes"
    ]
];

$refrigerantes = [
    [
        "nome" => "Coca cola",
        "foto" => "https://images.unsplash.com/photo-1622483767028-3f66f32aef97",
        "preco" => "8,90",
        "descricao" => "Refrigerante gelado e refrescante"
    ],
    [
        "nome" => "Suco de Laranja",
        "foto" => "https://www.receitasnestle.com.br/sites/default/files/styles/crop_article_banner_desktop_nes/public/2025-12/beneficios-suco-laranja-desktop.jpg?itok=TlPiOIjm",
        "preco" => "10,90",
        "descricao" => "Suco natural de laranja fresco"
    ],
    [
        "nome" => "Pepsi",
        "foto" => "https://images.unsplash.com/photo-1629203851122-3726ecdf080e",
        "preco" => "7,90",
        "descricao" => "Refrigerante gelado para acompanhar"
    ]
];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Burguer House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">Burguer House</div>

    <nav>
        <a href="#lanches">Lanches</a>
        <a href="#acompanhamentos">Acompanhamentos</a>
        <a href="#refrigerantes">Refrigerantes</a>
    </nav>
</header>

<div class="hero">
    <h1>Cardápio Premium</h1>
    <p>Os melhores sabores em um só lugar.</p>
</div>

<section id="lanches">
    <h2>Lanches</h2>
    <div class="container">
        <?php foreach($lanches as $item): ?>
            <div class="card">
                <img src="<?= $item['foto'] ?>">
                
                <div class="card-info">
                    <h3><?= $item['nome'] ?></h3>

                    <p class="descricao">
                        <?= $item['descricao'] ?>
                    </p>

                    <span class="preco">
                        R$ <?= $item['preco'] ?>
                    </span>

                    <button>Comprar</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section id="acompanhamentos">
    <h2>Acompanhamentos</h2>
    <div class="container">
        <?php foreach($acompanhamentos as $item): ?>
            <div class="card">
                <img src="<?= $item['foto'] ?>">

                <div class="card-info">
                    <h3><?= $item['nome'] ?></h3>

                    <p class="descricao">
                        <?= $item['descricao'] ?>
                    </p>

                    <span class="preco">
                        R$ <?= $item['preco'] ?>
                    </span>

                    <button>Comprar</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section id="refrigerantes">
    <h2>Refrigerantes</h2>
    <div class="container">
        <?php foreach($refrigerantes as $item): ?>
            <div class="card">
                <img src="<?= $item['foto'] ?>">

                <div class="card-info">
                    <h3><?= $item['nome'] ?></h3>

                    <p class="descricao">
                        <?= $item['descricao'] ?>
                    </p>

                    <span class="preco">
                        R$ <?= $item['preco'] ?>
                    </span>

                    <button>Comprar</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<footer>
    Burguer House ©️ 2025
</footer>

</body>
</html>