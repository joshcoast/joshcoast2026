/* global jQuery, wp */
jQuery(function ($) {
	const $list = $('.jc-reference-order');
	const itemSelector = '.jc-reference-order__item';
	const up = '.jc-reference-order__up';
	const down = '.jc-reference-order__down';

	if (!$list.length) {
		return;
	}

	function refreshButtons() {
		const $items = $list.children(itemSelector);
		$items.find(`${up}, ${down}`).attr('aria-disabled', 'false');
		$items.first().find(up).attr('aria-disabled', 'true');
		$items.last().find(down).attr('aria-disabled', 'true');
	}

	function announce($item) {
		refreshButtons();
		wp.a11y.speak(wp.i18n.sprintf(
			/* translators: 1: reference title, 2: new position, 3: total number of references. */
			wp.i18n.__('%1$s moved to position %2$d of %3$d.', 'jc-16bit-arcade'),
			$item.find('.jc-reference-order__title').text(),
			$item.index() + 1,
			$list.children(itemSelector).length
		));
	}

	$list.find('.jc-reference-order__handle').css('cursor', 'move');
	$list.sortable({
		axis: 'y',
		items: itemSelector,
		handle: '.jc-reference-order__handle',
		update: (_, ui) => announce(ui.item),
	});

	$list.on('click', `${up}, ${down}`, function () {
		const $button = $(this);
		if ($button.attr('aria-disabled') === 'true') {
			return;
		}

		const $item = $button.closest(itemSelector);
		if ($button.is(up)) {
			$item.insertBefore($item.prev(itemSelector));
		} else {
			$item.insertAfter($item.next(itemSelector));
		}
		$button.trigger('focus');
		announce($item);
	});

	refreshButtons();
});
