document.addEventListener("DOMContentLoaded", () => {
	// data
	let icon = "fa fa-snowflake-o",
		iconColor = "#a6e7ff",
		snowflakeLength = 0;// 0 - 100

	let snowflakesBox = document.createElement('div');

	snowflakesBox.className = "snowflakes-box";

	document.body.appendChild(snowflakesBox);

	function createEl() {
		for (let i = 0; i < snowflakeLength; i ++) {
			let snowflake = document.createElement('span'),
				faIcon = document.createElement('i');

				snowflake.className = "snowflake";
				faIcon.className = icon;
				snowflake.style.color = iconColor;

			snowflake.appendChild(faIcon);
			snowflakesBox.appendChild(snowflake);
		}
	}

	createEl();

	window.onorientationchange  = function () {
		snowflakesBox.innerHTML = '';

		setTimeout(function () {

			createEl();

		},100)
	};

});
