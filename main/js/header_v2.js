var header_drawer = new mdui.Drawer('#header_drawer');

function header_toggle_list() { header_drawer.toggle() }
function f_display_updateTips() {
	$("#update_information_displayed").html('<p id="header_display_update_information_area">网站已经升级了最新版本，但缓存数据仍然存储在本地。<a href="' + SITE_URL + 'doc/clearcache.php">点击查看如何清除缓存</a></p>');
	setTimeout(function() {
		$("#update_information_displayed").fadeOut()
	}, 1E4)
};
