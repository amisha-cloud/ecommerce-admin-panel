document.addEventListener("DOMContentLoaded", function () {

    const orderItems = document.getElementById("orderItems");
    const addRowBtn = document.getElementById("addRow");
    const grandSubtotal = document.getElementById("grandSubtotal");

    function calculateRow(row) {

        const product = row.querySelector(".product");
        const price = row.querySelector(".price");
        const quantity = row.querySelector(".quantity");
        const subtotal = row.querySelector(".subtotal");

        const selected = product.options[product.selectedIndex];

        let productPrice = selected.dataset.price || 0;

        price.value = productPrice;

        subtotal.value = (productPrice * quantity.value).toFixed(2);

        calculateGrandTotal();
    }

    function calculateGrandTotal() {

        let total = 0;

        document.querySelectorAll(".subtotal").forEach(function (item) {

            total += parseFloat(item.value || 0);

        });

        grandSubtotal.value = total.toFixed(2);
    }

    function attachEvents(row) {

        row.querySelector(".product").addEventListener("change", function () {

            calculateRow(row);

        });

        row.querySelector(".quantity").addEventListener("input", function () {

            calculateRow(row);

        });

        row.querySelector(".removeRow").addEventListener("click", function () {

            if (document.querySelectorAll("#orderItems tr").length > 1) {

                row.remove();

                calculateGrandTotal();

            } else {

                alert("At least one product is required.");

            }

        });

    }

    attachEvents(document.querySelector("#orderItems tr"));

    addRowBtn.addEventListener("click", function () {

        const firstRow = document.querySelector("#orderItems tr");

        const newRow = firstRow.cloneNode(true);

        newRow.querySelector(".product").selectedIndex = 0;
        newRow.querySelector(".price").value = "";
        newRow.querySelector(".quantity").value = 1;
        newRow.querySelector(".subtotal").value = "";

        orderItems.appendChild(newRow);

        attachEvents(newRow);

    });

});