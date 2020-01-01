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
});
