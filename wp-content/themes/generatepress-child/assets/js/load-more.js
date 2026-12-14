document.addEventListener('DOMContentLoaded', function () {
	var button = document.querySelector('.rh-load-more');
	var board = document.querySelector('.rh-board');
	if (!button || !board) return;

	button.addEventListener('click', function () {
		var page = parseInt(board.dataset.page || '1', 10);
		var maxPages = parseInt(board.dataset.maxPages || '1', 10);
		if (page >= maxPages) return;

		var nextPage = page + 1;
		var url = new URL(window.location.href);
		url.searchParams.set('remates_page', String(nextPage));
		button.disabled = true;
		button.textContent = 'Cargando...';

		fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
			.then(function (response) { return response.text(); })
			.then(function (html) {
				var doc = new DOMParser().parseFromString(html, 'text/html');
				var nextBoard = doc.querySelector('.rh-board');
				var cards = nextBoard ? nextBoard.querySelectorAll('.rh-card') : [];
				cards.forEach(function (card) { board.appendChild(document.importNode(card, true)); });
				board.dataset.page = String(nextPage);
				button.disabled = false;
				button.innerHTML = 'Cargar más remates <span aria-hidden="true">↓</span>';
				if (nextPage >= maxPages) {
					button.closest('.rh-results-more').remove();
				}
			})
			.catch(function () {
				button.disabled = false;
				button.innerHTML = 'Cargar más remates <span aria-hidden="true">↓</span>';
			});
	});
});
