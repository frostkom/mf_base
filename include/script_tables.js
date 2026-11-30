jQuery(function($)
{
	$(".tablenav .actions").each(function()
	{
		if($(this).children().length == 0)
		{
			$(this).addClass('hide');
		}
	});

	var dom_tables = $(".wp-list-table");

	if(dom_tables.length > 0)
	{
		dom_tables.removeClass('fixed').find("tr").each(function()
		{
			var self = $(this);

			if(self.find(".set_tr_color").length > 0)
			{
				self.find(".set_tr_color").each(function()
				{
					var add_class = $(this).attr('rel');

					if(add_class != '')
					{
						self.addClass(add_class);
					}
				});
			}
		});
	}

	var dom_obj_toggle = $(".view_data i");

	if(dom_obj_toggle.length > 0)
	{
		function toggle_data(dom_obj)
		{
			dom_obj.toggleClass('fa-eye-slash fa-eye').parents("tr").next("tr").toggleClass('hide');
		}

		dom_obj_toggle.on('click', function()
		{
			var dom_obj = $(this);

			toggle_data(dom_obj.parents("tr").siblings("tr").find(".view_data .fa-eye-slash"));
			toggle_data(dom_obj);
		});
	}
});