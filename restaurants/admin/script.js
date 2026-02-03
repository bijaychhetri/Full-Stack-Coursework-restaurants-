
document.getElementById("search").addEventListener("keyup", function() {
    let search = this.value.toLowerCase();
    let rows = document.querySelectorAll("#items-body tr");
    
    rows.forEach(function(row) {
        let name = row.querySelector(".item-name").textContent.toLowerCase();
        let category = row.querySelector(".item-category").textContent.toLowerCase();
        
        if (name.includes(search) || category.includes(search)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});


document.querySelectorAll(".edit-btn").forEach(function(btn) {
    btn.addEventListener("click", function() {
        let row = this.closest("tr");
        let id = row.getAttribute("data-id");
        let name = row.querySelector(".item-name").textContent;
        let price = row.querySelector(".item-price").textContent;
        let category = row.querySelector(".item-category").textContent;
        
        // Show edit form
        let newName = prompt("Enter new name:", name);
        if (newName === null) return;
        
        let newPrice = prompt("Enter new price:", price);
        if (newPrice === null) return;
        
        let newCategory = prompt("Enter new category:", category);
        if (newCategory === null) return;
        
        // Send update request
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "edit_items.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        
        xhr.onload = function() {
            if (this.responseText === "success") {
                alert("Item updated successfully!");
                location.reload();
            } else {
                alert("Error: " + this.responseText);
            }
        };
        
        xhr.send("id=" + encodeURIComponent(id) + 
                 "&name=" + encodeURIComponent(newName) + 
                 "&price=" + encodeURIComponent(newPrice) + 
                 "&category=" + encodeURIComponent(newCategory) +
                 "&csrf_token=" + encodeURIComponent(CSRF_TOKEN));
    });
});

// Delete button functionality
document.querySelectorAll(".delete-btn").forEach(function(btn) {
    btn.addEventListener("click", function() {
        let row = this.closest("tr");
        let id = row.getAttribute("data-id");
        let name = row.querySelector(".item-name").textContent;
        
        // Confirmation prompt
        if (confirm("Are you sure you want to delete '" + name + "'?")) {
            // Send delete request
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "delete_items.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            
            xhr.onload = function() {
                if (this.responseText === "success") {
                    alert("Item deleted successfully!");
                    location.reload();
                } else {
                    alert("Error: " + this.responseText);
                }
            };
            
            xhr.send("id=" + encodeURIComponent(id) + 
                     "&csrf_token=" + encodeURIComponent(CSRF_TOKEN));
        }
    });
});
