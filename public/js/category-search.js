let search = document.getElementById("search");
let table = document.getElementById("categoryTable");

search.addEventListener("keyup", function () {

    let keyword = search.value;

    fetch("/api/categories/search?keyword=" + keyword)
        .then(response => response.json())
        .then(data => {

            table.innerHTML = "";

            data.forEach(function(category){

                table.innerHTML += `
                    <tr>

                        <td>${category.id}</td>

                        <td>${category.name}</td>

                        <td>${category.description}</td>

                        <td>
                            ${category.status == 1 ? "Active" : "Inactive"}
                        </td>

                        <td>--</td>

                    </tr>
                `;

            });

        });

});