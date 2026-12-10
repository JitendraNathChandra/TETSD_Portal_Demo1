$(function () {
    $("#key_official").dataTable( {
		"ordering": false,
        // "pagingType": "full_numbers",
        "lengthChange": false,
        pagingType: 'full_numbers'

    } );
    $(".activity_events_main_left:even").css("background-color","#2072c1"); 
		$(".activity_events_main_left:odd").css("background-color","#de670f"); 
        $(".activity_image").click(function() {
			var img=$(this).attr('src');
			//$.fancybox.open(img);
            // $.fancybox.open([
            //     { src: $(this).attr('src'), type: 'image' }
            // ]);
		});
});
