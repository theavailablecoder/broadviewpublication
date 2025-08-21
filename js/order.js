$("#submit_order_btn").on("click", function (event) {
	event.preventDefault(); // Prevent default form submission

	var proceed = true;
	$("#contact_form input[required], #contact_form textarea[required]").each(
		function () {
			$(this).css("border-color", "");
			if (!$.trim($(this).val())) {
				$(this).css("border-color", "#e44747");
				$("#order_results")
					.html(
						'<br><div class="alert alert-danger">Please fill out the required fields.</div>'
					)
					.show();
				proceed = false;
			}
			var email_reg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
			if (
				$(this).attr("type") === "email" &&
				!email_reg.test($.trim($(this).val()))
			) {
				$(this).css("border-color", "#e44747");
				$("#order_results")
					.html(
						'<br><div class="alert alert-danger">Please enter a valid email address.</div>'
					)
					.show();
				proceed = false;
			}
		}
	);

	if (proceed) {
		var post_data = {
			user_name: $("input[name=name]").val(),
			user_email: $("input[name=email]").val(),
			age: $("input[name=age]").val(),
			phone_number: $("input[name=phone_number]").val(),
			school: $("input[name=school]").val(),
			city_state: $("input[name=city_state]").val(),
			address: $("input[name=address]").val(),
			requirements: $("textarea[name=requirements]").val(),
		};

		$.post(
			"order.php",
			post_data,
			function (response) {
				var output =
					'<br><div class="alert alert-' +
					response.type +
					'">' +
					response.text +
					"</div>";
				$("html, body").animate(
					{ scrollTop: $("#contact_form").offset().top - 50 },
					2000
				);
				$("#order_results").hide().html(output).slideDown();
				if (response.type === "success") {
					$("#contact_form input, #contact_form textarea").val("");
				}
			},
			"json"
		);
	}
});
