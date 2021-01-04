$(function() {
	var header_toggle = !1;
	$(".header-toggle").click(function() {
		header_toggle ? ($("#headeritem-main").css("display", ""), $(".headersearch_box").css("display", ""), $(".header-toggle").text("菜单"), header_toggle = !1) : ($("#headeritem-main").css("display", "block"), $(".headersearch_box").css("display", "block"), $(".header-toggle").text("关闭"), header_toggle = !0)
	});
	$(".header_userframe").mouseover(function() {
		$("#headerbox_user_popmenu_frame").show()
	}).mouseleave(function() {
		$("#headerbox_user_popmenu_frame").is(":hover") || $("#headerbox_user_popmenu_frame").hide()
	});
	$("#headerbox_user_popmenu_frame").mouseleave(function() {
		$("#headerbox_user_popmenu_frame").hide()
	})
})
var headerbox_user_popmenu_frame_status = false;
$("body").on("touchstart", function(locate) {
	var touchlocateX = parseInt(((locate.originalEvent.targetTouches[0]).pageX) + "");
	var touchlocateY = parseInt(((locate.originalEvent.targetTouches[0]).pageY) + "");
	if ($(".header_userframe").length > 0 && $("#headerbox_user_popmenu_frame").length > 0) {
		var header_userframe_X = parseInt(($(".header_userframe").offset().left) + "") - 5;
		var header_userframe_Y = parseInt(($(".header_userframe").offset().top) + "") - 5;
		var header_userframe_W = parseInt(($(".header_userframe").width()) + "") + 10;
		var header_userframe_H = parseInt(($(".header_userframe").height()) + "") + 10;
		var header_userframe_R = header_userframe_X + header_userframe_W;
		var header_userframe_B = header_userframe_Y + header_userframe_H;
		if (touchlocateX > header_userframe_X && touchlocateX < header_userframe_R && touchlocateY > header_userframe_Y && touchlocateY < header_userframe_B) {
			$("#headerbox_user_popmenu_frame").show();
			headerbox_user_popmenu_frame_status = true
		}
	}
}).on("touchend", function() {
	if ($(".header_userframe").length > 0 && $("#headerbox_user_popmenu_frame").length > 0) {
		if (headerbox_user_popmenu_frame_status != true) {
			if (!$("#headerbox_user_popmenu_frame").is(":hover")) {
				$("#headerbox_user_popmenu_frame").hide()
			}
		} else {
			headerbox_user_popmenu_frame_status = false
		}
	}
});
function f_display_updateTips() {
	$("#update_information_displayed").html('<p id="header_display_update_information_area">网站已经升级了最新版本，但缓存数据仍然存储在本地。<a href="' + SITE_URL + 'doc/clearcache.php">点击查看如何清除缓存</a></p>');
	setTimeout(function() {
		$("#update_information_displayed").fadeOut()
	}, 1E4)
};
