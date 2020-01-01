function fs_2reply_editor(c, b, a, d) {
	$("#" + c)[0] && ($("#f_reply_" + b + "_editor textarea")[0] || (a = '<div id="f_reply_' + b + '_editor" class="forum_2reply_editor"' + (d ? ' style="margin-left: 100px"' : "") + '>\n<form method="post" action="./reply/">\n' + ('<input type="hidden" name="tid" value="' + a + '">\n'), a += '<input type="hidden" name="rid" value="' + b + '">\n', a += '<textarea placeholder="输入回复内容..." name="reply"></textarea>\n', a += '<input type="submit" value="回复">\n', a += "<a href=\"javascript:fs_2reply_editor_close('f_reply_" + b + '_editor\');" class="x_close">关闭</a>\n', a += "</form>\n", a += "</div>\n", $("#" + c).after(a)), $("#f_reply_" + b + "_editor textarea").focus())
}

function fs_2reply_editor_close(c) {
	$("#" + c).remove()
};

function fs_2reply_shower(c, b, a, d, e, f, g, h, k) {
	$("#" + c)[0] && (a = '<div id="f_reply_' + b + '" class="forum_reply_item forum_2reply_item">\n<div class="x_avatar">\n' + ('<img src="' + a + '">\n'), a += "</div>\n", a += '<div class="x_info">\n', a = a + ('<a href="../user/?' + d + '" class="x_title">' + e + '</a> 回复了 <a href="#f_reply_' + f + '" class="x_title x_reply_link">评论</a> / <a href="javascript:fs_2reply_editor(\'f_reply_' + b + "', '" + b + "', '" + g + "', true);\">回复</a>\n") + ('<span class="x_date">' + h + "</span>\n") + '<div class="x_content">\n', a += k + "\n", a += "</div>\n", a += "</div>\n", a += "</div>\n", $("#" + c).after(a))
};

function fs_reply_highlight(b) {
	b.onhashchange = function() {
		var a = window.location.hash; - 1 < a.indexOf("#f_reply_") && $(a)[0] && ($(".forum_reply_item .x_avatar img").css("border", "1px solid #d0d0d0"), $(a + " .x_avatar img").css("border", "1px solid #e53935"))
	}
};
