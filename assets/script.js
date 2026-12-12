// buka tutup menu di HP
var tombol = document.getElementById("tombolMenu");
var menu = document.getElementById("menuUtama");

if (tombol) {
    tombol.addEventListener("click", function () {
        menu.classList.toggle("buka");
    });
}

// pencarian judul langsung (tanpa reload)
var kotakCari = document.getElementById("cari");

if (kotakCari) {
    kotakCari.addEventListener("keyup", function () {
        var kata = kotakCari.value.toLowerCase();
        var semuaItem = document.querySelectorAll(".item-cari");

        for (var i = 0; i < semuaItem.length; i++) {
            var judul = semuaItem[i].querySelector("h3").innerText.toLowerCase();
            if (judul.indexOf(kata) > -1) {
                semuaItem[i].style.display = "";
            } else {
                semuaItem[i].style.display = "none";
            }
        }
    });
}