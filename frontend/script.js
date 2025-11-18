const API_URL = "http://127.0.0.1:8000";

async function loadProducts() {
    try {
        const response = await fetch(`${API_URL}/api/products`);
        const data = await response.json();

        console.log(data);

        let html = "";

        data.forEach(p => {
            let img = p.image ? `${API_URL}/storage/${p.image}` : "";

            html += `
                <div class="product">
                    ${img ? `<img src="${img}" alt="Product Image">` : ""}
                    <h3>${p.name}</h3>
                    <p>Price: ₹${p.price}</p>
                </div>
            `;
        });

        document.getElementById("product-list").innerHTML = html;

    } catch (error) {
        console.log("Error loading products:", error);
        document.getElementById("product-list").innerHTML =
            "<p style='color:red;'>Failed to load products.</p>";
    }
}

loadProducts();
