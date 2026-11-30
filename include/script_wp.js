jQuery(function($)
{
	/* Search */
	var dom_form = $("form .search-box input[type='search']"),
		action = dom_form.parents("form").attr('rel');

	if(action && action != '')
	{
		dom_form.autocomplete(
		{
			source: function(request, response)
			{
				$.ajax(
				{
					url: script_base_wp.ajax_url,
					type: 'post',
					dataType: 'json',
					data: {
						action: action,
						s: request.term
					},
					success: function(data)
					{
						response(data);
					}
				});
			},
			minLength: 3
		});

		dom_form.bind("autocompleteopen", function(e, ui)
		{
			var dom_result = $('.ui-autocomplete'),
				search_width = $(e.target).outerWidth(),
				result_width = dom_result.outerWidth(),
				result_left = parseInt(dom_result.css('left')),
				result_left_new = (result_left - (result_width - search_width));

			dom_result.css({'left': result_left_new + 'px'});
		});
	}

	/* Look for user notifications */
	function send_notification(value)
	{
		if(Notification.permission !== "granted")
		{
			Notification.requestPermission();
		}

		else
		{
			var notification = new Notification(value.title, {
				tag: value.tag,
				icon: (value.icon ? value.icon : ""),
				body: (value.text ? value.text : ""),
			});

			if(value.link && value.link != '')
			{
				notification.onclick = function()
				{
					window.open(value.link);
				};
			}
		}
	}

	function api_base_notifications()
	{
		$.ajax(
		{
			url: script_base_wp.ajax_url,
			type: 'post',
			dataType: 'json',
			data: {
				action: 'api_base_notifications'
			},
			success: function(data)
			{
				if(data.success)
				{
					$.each(data.notifications, function(index, value)
					{
						send_notification(value);
					});
				}
			}
		});
	}

	if('Notification' in window)
	{
		setInterval(function()
		{
			api_base_notifications();
		}, 120000);
	}
});