$(document).ready(function(){
	// Run on page load
	cat();
	brand();
	product();
	page();
	checkOutDetails();

	// Load categories
	
	// Load sidebar categories
function cat() {
    $.ajax({
        url: "action.php",
        method: "POST",
        data: { category: 1 },
        success: function (response) {
            $("#get_category").html(response);
        },
        error: function (xhr) {
            console.error("Category load error:", xhr.responseText);
        }
    });
}

// Handle category click to fetch products
$(document).on("click", ".getcategory", function (e) {
    e.preventDefault();
    const catId = $(this).data("id");

    $.ajax({
        url: "action.php",
        method: "POST",
        data: { get_selected_category: 1, cat_id: catId },
        success: function (data) {
            $("#get_product").html(data); // Loads into right column only
        },
        error: function (xhr) {
            console.error("Product load failed:", xhr.responseText);
        }
    });
});

// Initial call to load categories
$(document).ready(function () {
    cat();
});
	// Load brands
	function brand(){
		$.ajax({
			url: "action.php",
			method: "POST",
			data: { brand: 1 },
			success: function(data){
				$("#get_brand").html(data);
			},
			error: function(xhr, status, error){
				console.error("Brand fetch failed:", error);
			}
		});
	}

	// Load products
	function product(){
		$.ajax({
			url: "action.php",
			method: "POST",
			data: { getProduct: 1 },
			success: function(data){
				$("#get_product").html(data);
			},
			error: function(xhr, status, error){
				console.error("Product fetch failed:", error);
			}
		});
	}
	$("body").on("click", ".category", function(event){
		event.preventDefault();
		var cid = $(this).attr('cid');
		$("#get_product").html("<h3>Loading...</h3>");
		$.ajax({
			url: "action.php",
			method: "POST",
			data: { get_seleted_Category: 1, cat_id: cid },
			success: function(data){
				$("#get_product").html(data);
				if($("body").width() < 480){
					$("body").scrollTop(683);
				}
			},
			error: function(xhr, status, error){
				console.error("Category filter failed:", error);
			}
		});
	});

	$("body").on("click", ".selectBrand", function(event){
		event.preventDefault();
		var bid = $(this).attr('bid');
		$("#get_product").html("<h3>Loading...</h3>");
		$.ajax({
			url: "action.php",
			method: "POST",
			data: { selectBrand: 1, brand_id: bid },
			success: function(data){
				$("#get_product").html(data);
				if($("body").width() < 480){
					$("body").scrollTop(683);
				}
			},
			error: function(xhr, status, error){
				console.error("Brand filter failed:", error);
			}
		});
	});

	$("#search_btn").click(function(){
		var keyword = $("#search").val().trim();
		if(keyword !== ""){
			$("#get_product").html("<h3>Loading...</h3>");
			$.ajax({
				url: "action.php",
				method: "POST",
				data: { search: 1, keyword: keyword },
				success: function(data){
					$("#get_product").html(data);
					if($("body").width() < 480){
						$("body").scrollTop(683);
					}
				},
				error: function(xhr, status, error){
					console.error("Search failed:", error);
				}
			});
		}
	});

	$("#login").on("submit", function(event){
		event.preventDefault();
		$(".overlay").show();
		$.ajax({
			url: "login.php",
			method: "POST",
			data: $("#login").serialize(),
			success: function(data){
				if(data === "login_success"){
					window.location.href = "profile.php";
				} else if(data === "cart_login"){
					window.location.href = "cart.php";
				} else {
					$("#e_msg").html(data);
					$(".overlay").hide();
				}
			},
			error: function(xhr, status, error){
				console.error("Login failed:", error);
				$(".overlay").hide();
			}
		});
	});

	$("#signup_form").on("submit", function(event){
		event.preventDefault();
		$(".overlay").show();
		$.ajax({
			url: "register.php",
			method: "POST",
			data: $("#signup_form").serialize(),
			success: function(data){
				$(".overlay").hide();
				if(data === "register_success"){
					window.location.href = "cart.php";
				} else {
					$("#signup_msg").html(data);
				}
			},
			error: function(xhr, status, error){
				console.error("Signup failed:", error);
				$(".overlay").hide();
			}
		});
	});

	$("body").on("click", "#product", function(event){
		event.preventDefault();
		var pid = $(this).attr("pid");
		$(".overlay").show();
		$.ajax({
			url: "action.php",
			method: "POST",
			data: { addToCart: 1, proId: pid },
			success: function(data){
				count_item();
				getCartItem();
				$('#product_msg').html(data);
				$('.overlay').hide();
			},
			error: function(xhr, status, error){
				console.error("Add to cart failed:", error);
				$('.overlay').hide();
			}
		});
	});

	function count_item(){
		$.ajax({
			url: "action.php",
			method: "POST",
			data: { count_item: 1 },
			success: function(data){
				$(".badge").html(data);
			}
		});
	}

	function getCartItem(){
		$.ajax({
			url: "action.php",
			method: "POST",
			data: { Common: 1, getCartItem: 1 },
			success: function(data){
				$("#cart_product").html(data);
			}
		});
	}

	$("body").on("keyup", ".qty", function(event){
		var row = $(this).closest("tr");
		let price = parseFloat(row.find('.price').val()) || 0;
		let qty = parseInt($(this).val()) || 1;
		qty = qty < 1 ? 1 : qty;
		let total = price * qty;
		row.find('.total').val(total);

		let net_total = 0;
		$('.total').each(function(){
			net_total += parseFloat($(this).val()) || 0;
		});
		$('.net_total').html("Total : $ " + net_total.toFixed(2));
	});
$("body").on("click", ".remove", function (e) {
    e.preventDefault(); // Prevent default behavior if it's a button or link

    const remove_id = $(this).attr("remove_id"); // or use .data("id") if you use data-id

    $.ajax({
        url: "action.php",
        method: "POST",
        data: { removeItemFromCart: 1, rid: remove_id },
        success: function (response) {
            $("#cart_msg").html(response);  // Display success alert
            checkOutDetails();              // Refresh cart summary
        },
        error: function (xhr, status, error) {
            console.error("Error removing item:", error);
            $("#cart_msg").html(`
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Failed to remove item. Please try again.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `);
        }
    });
});
	$("body").on("click", ".update", function(){
		let row = $(this).closest("tr");
		let update_id = $(this).attr("update_id");
		let qty = parseInt(row.find(".qty").val()) || 1;
		$.ajax({
			url: "action.php",
			method: "POST",
			data: { updateCartItem: 1, update_id: update_id, qty: qty },
			success: function(data){
				$("#cart_msg").html(data);
				checkOutDetails();
			}
		});
	});


	function checkOutDetails(){
		$(".overlay").show();
		$.ajax({
			url: "action.php",
			method: "POST",
			data: { Common: 1, checkOutDetails: 1 },
			success: function(data){
				$(".overlay").hide();
				$("#cart_checkout").html(data);
				net_total();
				 },
        error: function(xhr, status, error) {
            console.error("Checkout load failed:", error);
			 alert("Error contacting server.");
			}
		});
	}

	function net_total(){
		let net_total = 0;
		$('.qty').each(function(){
			let row = $(this).closest("tr");
			let price = parseFloat(row.find('.price').val()) || 0;
			let qty = parseInt($(this).val()) || 1;
			row.find('.total').val(price * qty);
		});
		$('.total').each(function(){
			net_total += parseFloat($(this).val()) || 0;
		});
		$('.net_total').html("Total : $ " + net_total.toFixed(2));
	}

	page();
	function page(){
		$.ajax({
			url: "action.php",
			method: "POST",
			data: { page: 1 },
			success: function(data){
				$("#pageno").html(data);
			}
		});
	}

	$("body").on("click", "#page", function(){
		var pn = $(this).attr("page");
		$.ajax({
			url: "action.php",
			method: "POST",
			data: { getProduct: 1, setPage: 1, pageNumber: pn },
			success: function(data){
				$("#get_product").html(data);
			}
		});
	});
});
