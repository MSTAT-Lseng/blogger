function ft_create_avatarIndex(b, a) {
	a = '<div class="topic_create_avatarselector" onclick="ft_create_avatarIndex_close();">\n<div class="x_window">\n<h2>添加图片</h2>\n<input type="text" id="topic_create_avatarselector_input" placeholder="请输入图片直链链接" maxlength="80">\n' + ("<a href=\"javascript:ft_create_avatarIndex_kl($('#topic_create_avatarselector_input').val(), '" + b + "', '" + a + '\');" class="button_grey_small">插入</a>\n') + '<p style="color: #555">推荐使用 <a href="http://sm.ms" target="_blank">sm.ms</a> 上传直链链接，上传完毕后切换到 Image URL 选项卡即可获得含有 loli.net 的图片直链链接。</p>\n<img src="../../main/img/smms_img.png" style="width: auto; max-width: 100%">\n';
	a += "</div>\n";
	a += "</div>\n";
	$("#" + b).after(a)
}

function ft_create_avatarIndex_close() {
	$(".topic_create_avatarselector .x_window").is(":hover") || $(".topic_create_avatarselector").remove()
}

function ft_create_avatarIndex_close_direct() {
	$(".topic_create_avatarselector").remove()
}

function ft_create_avatarIndex_kl(b, a, c) {
	$("#" + a).attr("src", b);
	$("#" + c).val(b);
	ft_create_avatarIndex_close_direct()
};

function ft_change_itemInsert(b, d) {
	100 < $("#" + b + " li").length ? alert("一个话题订阅最多能够绑定100个条目，目前已达上限。") : (b = '<div class="topic_change_insertPanel" onclick="ft_change_closeInsert();">\n<div class="x_content">\n<h2>插入条目</h2>\n<input type="text" placeholder="请输入文章TID" id="topic_change_insertPanel_input">\n' + ("<a href=\"javascript:ft_change_scanner($('#topic_change_insertPanel_input').val(),'" + d + "', $('#topic_change_insertPanel_error'), '" + b + '\');" class="button_grey_small">插入</a>\n') + '<div style="color: red; padding-top: 10px" id="topic_change_insertPanel_error"></div>\n</div>\n', b += "</div>\n", $("body").append(b))
}

function ft_change_closeInsert() {
	$(".topic_change_insertPanel .x_content").is(":hover") || $(".topic_change_insertPanel").remove()
}

function ft_change_closeInsert_direct() {
	$(".topic_change_insertPanel").remove()
}

function ft_change_cachenum(a, e) {
	switch (arguments.length) {
	case 1:
		return parseInt(Math.random() * a + 1, 10);
	case 2:
		return parseInt(Math.random() * (e - a + 1) + a, 10);
	default:
		return 0
	}
}

function ft_change_scanner(a, e, g, f) {
	$.post(SITE_URL + "topic/api/insert_scanner/", {
		keyword: e,
		tid: a
	}, function(c, b) {
		var d = (new Date).getTime() + ft_change_cachenum(10, 1E4);
		"success" == b ? (b = JSON.parse(c), c = b.msg, b.code ? (b = '<li id="ft_cid_cache_' + d + '">\n' + ('<span class="topic_change_tid_p">' + a + "</span>\n"), b = b + ('<div class="x_left"><a href="../../forum/?tid=' + a + '" target="_blank">' + c + "</a></div>\n") + '<div class="x_right">\n<a href="javascript:ft_change_upItem($(\'#ft_cid_cache_' + d + '\'));" class="topic_change_main_upItem" title="向上移动条目"></a>\n', b += "<a href=\"javascript:ft_change_downItem($('#ft_cid_cache_" + d + '\'));" class="topic_change_main_downItem" title="向下移动条目"></a>\n', b += "<a href=\"javascript:ft_change_deleteItem($('#ft_cid_cache_" + d + '\'), \'topic_change_main_cp\');" title="删除条目"><img src="../../main/img/forum_delete.png"></a>\n', b += "</div>\n", b += '<div class="clear"></div>\n', b += "</li>\n", 0 < $("#" + f + " li").length ? $("#" + f).append(b) : $("#" + f).html(b), ft_change_closeInsert_direct()) : g.html("<b>错误</b>：" + c)) : g.html("<b>错误</b>：网络错误")
	})
}

function ft_change_upItem(a) {
	a.prev().children(".topic_change_tid_p")[0] && a.prev().insertAfter(a)
}

function ft_change_downItem(a) {
	a.next().children(".topic_change_tid_p")[0] && a.next().insertBefore(a)
};

function ft_change_clearItem(a) {
	$("#" + a).html('<div class="topic_change_main_empty">还没有条目记录<br>请从上方添加一条记录到此处</div>')
};

function ft_change_deleteItem(b, a) {
	1 == $("#" + a + " li").length ? ft_change_clearItem(a) : b.remove()
};

function ft_change_makeArr(b, c) {
	var a = "0xtp";
	$("." + c).each(function() {
		a += "," + $(this).text()
	});
	$("#" + b).val(a);
	return !1
};
