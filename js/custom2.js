document.addEventListener("DOMContentLoaded", function () {
	// Read More
	document.getElementById("readMoreBtn").addEventListener("click", function () {
		var moreContent = document.getElementById("moreContent");
		var btn = this;

		if (moreContent.style.display === "none") {
			moreContent.style.display = "block";
			btn.textContent = "Read less";
		} else {
			moreContent.style.display = "none";
			btn.textContent = "Read more";
		}
	});

	// Contact Form
	// document
	// 	.getElementById("contact_form")
	// 	.addEventListener("submit", function (event) {
	// 		event.preventDefault(); // Prevent the default form submission

	// 		const formData = new FormData(this);

	// 		fetch("send_email.php", {
	// 			method: "POST",
	// 			body: formData,
	// 		})
	// 			.then((response) => response.text())
	// 			.then((data) => {
	// 				document.getElementById(
	// 					"contact_results"
	// 				).innerHTML = `<p>${data}</p>`;
	// 				if (data.includes("Thank you")) {
	// 					document.getElementById("contact_form").reset(); // Reset form on success
	// 				}
	// 			})
	// 			.catch((error) => {
	// 				document.getElementById(
	// 					"contact_results"
	// 				).innerHTML = `<p>There was an error sending your message. Please try again later.</p>`;
	// 				console.error("Error:", error);
	// 			});
	// 	});
});
