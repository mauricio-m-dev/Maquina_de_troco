(() => {
  "use strict";

  // Lógica de Validação do Bootstrap
  const forms = document.querySelectorAll(".needs-validation");
  Array.from(forms).forEach((form) => {
    form.addEventListener(
      "submit",
      (event) => {
        const datalistInputs = form.querySelectorAll("[list]");
        validateDatalists(datalistInputs);

        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add("was-validated");
      },
      false
    );
  });

  // Lógica de Input)
  const datalistInputs = document.querySelectorAll("[list]");
  datalistInputs.forEach((input) => {
    input.addEventListener("input", function () {
      // Valida se o item existe na lista
      const isValid = validateSingleInput(this);

      // Se for o campo de "Nome do Produto", tenta atualizar o preço
      if (this.id === "buyName") {
        updatePriceInternal(this.value, isValid);
      }
    });
  });

  function validateDatalists(inputs) {
    inputs.forEach((input) => {
      validateSingleInput(input);
    });
  }

  function validateSingleInput(input) {
    const listId = input.getAttribute("list");
    const datalist = document.getElementById(listId);

    if (datalist) {
      // Cria array com as opções
      const opts = Array.from(datalist.options).map((o) =>
        (o.value || "").toString().toLowerCase()
      );
      const value = (input.value || "").toString().trim().toLowerCase();

      // Se digitou algo e não está na lista
      if (value !== "" && !opts.includes(value)) {
        input.setCustomValidity(
          "Por favor, selecione um item válido na lista."
        );
        return false;
      } else {
        input.setCustomValidity("");
        return true;
      }
    }
    return true;
  }

  function updatePriceInternal(selectedName, isValid) {
    const priceInput = document.getElementById("buyPrice");
    if (!priceInput) return;

    // Se o input não for válido, limpa o preço
    if (!isValid) {
      priceInput.value = "";
      return;
    }

    // Verifica se productsData existe
    if (typeof productsData !== "undefined") {
      // Procura o produto
      const product = productsData.find(
        (item) => item.name.toLowerCase() === selectedName.toLowerCase()
      );

      if (product) {
        priceInput.value = product.price;
      } else {
        priceInput.value = "";
      }
    }
  }
})();
