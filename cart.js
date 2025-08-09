document.addEventListener("DOMContentLoaded", function () {
    const cartSidebar = document.getElementById("cart-sidebar");
    const cartCount = document.getElementById("cart-count");
    const cartItemsContainer = document.getElementById("cart-items");
    const totalHargaElement = document.getElementById("total-harga");

    // Fungsi buka/tutup sidebar keranjang
    window.toggleCart = function() {
        if (cartSidebar.classList.contains("cart-closed")) {
            cartSidebar.classList.remove("cart-closed");
            cartSidebar.classList.add("cart-open");
        } else {
            cartSidebar.classList.remove("cart-open");
            cartSidebar.classList.add("cart-closed");
        }
    };

    // Fungsi hapus produk
    function hapusProduk(id_produk) {
        fetch("hapus_keranjang.php?id=" + id_produk)
        .then(response => response.json())  // Pastikan pakai .json()!
        .then(data => {
            if (data.status === "success") {
                // Hapus elemen cart-item di DOM
                const item = document.querySelector(`.cart-item[data-id="${id_produk}"]`);
                if (item) item.remove();

                // Update total harga
                totalHargaElement.innerText = "Rp " + data.total.toLocaleString();

                // Update jumlah item di ikon keranjang
                cartCount.textContent = data.jumlah_total;
            }
        })
        .catch(error => console.error("Error:", error));
    }

    // Fungsi update cart (tambah/kurang)
    function updateCart(id_produk, aksi) {
        fetch("updatecart.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `id_produk=${id_produk}&aksi=${aksi}`
        })
        .then(response => response.json()) // parse JSON
        .then(data => {
            if (data.status === "success") {
                // Ganti seluruh isi cart-items dengan HTML baru
                cartItemsContainer.innerHTML = data.cart_html;

                // Update total harga
                totalHargaElement.innerText = "Rp " + data.total.toLocaleString();

                // Update jumlah item di ikon keranjang
                cartCount.textContent = data.jumlah_total;
            }
        })
        .catch(error => console.error("Error:", error));
    }

    // Event delegation: handle klik di dalam cart-items
    cartItemsContainer.addEventListener("click", function (e) {
        if (e.target.classList.contains("remove-btn")) {
            e.preventDefault();
            const id_produk = e.target.getAttribute("data-id");
            hapusProduk(id_produk);
        }

        if (e.target.classList.contains("btn-update")) {
            e.preventDefault();
            const id_produk = e.target.getAttribute("data-id");
            const aksi = e.target.getAttribute("data-action");
            updateCart(id_produk, aksi);
        }
    });
});
