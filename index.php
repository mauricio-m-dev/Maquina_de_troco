<?php

require_once __DIR__ . '/vendor/autoload.php';

use Controller\ProductController;

$ProductController = new ProductController();
$msgFeedback = '';

$products = $ProductController->getAllProducts();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['name'], $_POST['price'])) {
        $name = htmlspecialchars($_POST['name']);
        $price = $_POST['price'];

        if ($ProductController->checkProduct($name)) {
            $msgFeedback = 'Já existe um produto cadastrado com esse nome. Tente outro!';
        } else {
            if ($ProductController->createProduct($name, $price)) {
                $products = $ProductController->getAllProducts();
                $msgFeedback = 'Produto cadastrado com sucesso!';

                header('Location: index.php');
                exit();
            } else {
                $msgFeedback = 'Erro ao cadastrar produto.';
            }
        }
    }
}

?>

<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MÁQUINA DE VENDAS COM TROCO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body class="p-4">
    <h3>Painel de Controle</h3>
    <hr>

    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ModalRegister">
        Registrar produto
    </button>

    <div class="modal fade" id="ModalRegister" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content needs-validation" method="POST" novalidate>
                <input type="hidden" name="action" value="register">

                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Registrar produto</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <label for="regName" class="form-label">Nome</label>
                    <input name="name" type="text" id="regName" class="form-control" placeholder="Nome do produto"
                        required>
                    <div class="invalid-feedback">Informe o nome do produto.</div>

                    <label for="regPrice" class="form-label mt-3">Valor</label>
                    <input name="price" type="number" step="0.01" id="regPrice" class="form-control"
                        placeholder="Valor do produto" required>
                    <div class="invalid-feedback">Informe o valor do produto.</div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="submit" class="btn btn-primary">Registrar</button>
                </div>
            </form>
        </div>
    </div>

    <button type="button" class="btn btn-success ms-2" data-bs-toggle="modal" data-bs-target="#ModalBuy">
        Comprar produto
    </button>

    <div class="modal fade" id="ModalBuy" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content needs-validation" method="POST" novalidate>
                <input type="hidden" name="action" value="buy">

                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Comprar produto</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <label for="buyName" class="form-label">Selecione o produto</label>

                    <input name="name" type="text" class="form-control" list="productList" id="buyName"
                        placeholder="Nome do produto" required autocomplete="off">

                    <datalist id="productList">
                        <?php if (!empty($products)): ?>
                            <?php foreach ($products as $product): ?>
                                <option value="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php endforeach; ?>
                            <?php endif; ?>
                    </datalist>
                    <div class="invalid-feedback">Informe o nome do produto.</div>

                    <label for="buyPrice" class="form-label mt-3">Valor (R$)</label>

                    <input name="price" type="number" step="0.01" id="buyPrice" class="form-control"
                        placeholder="Valor automático" required readonly>
                    <div class="invalid-feedback">O valor será preenchido automaticamente.</div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="submit" class="btn btn-primary">Comprar</button>
                </div>
            </form>
        </div>
    </div>

    <script src="Template/Assets/Js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

    <script>
        const productsData = <?php echo json_encode($products); ?>;
    </script>
</body>

</html>