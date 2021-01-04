function fs_2reply_editor(c, b, a, d) {
	$("#" + c)[0] && ($("#f_reply_" + b + "_editor textarea")[0] || (a = '<div id="f_reply_' + b + '_editor" class="forum_2reply_editor"' + (d ? ' style="margin-left: 100px"' : "") + '>\n<form method="post" action="./reply/">\n' + ('<input type="hidden" name="tid" value="' + a + '">\n'), a += '<input type="hidden" name="rid" value="' + b + '">\n', a += '<textarea placeholder="输入回复内容..." name="reply"></textarea>\n', a += '<input type="submit" value="回复">\n', a += "<a href=\"javascript:fs_2reply_editor_close('f_reply_" + b + '_editor\');" class="x_close">关闭</a>\n', a += "</form>\n", a += "</div>\n", $("#" + c).after(a)), $("#f_reply_" + b + "_editor textarea").focus())
}

function fs_2reply_editor_close(c) {
	$("#" + c).remove()
};

function fs_2reply_shower(b, c, g, d, h, k, e, l, f) {
	var a = "";
	a = $("#" + b).hasClass("forum_reply_tag") || $("#" + b).hasClass("forum_reply2_tag") ? a + '<div class="forum_2reply_frame">\n' : a + "<div>";
	a = a + ('<ul class="mdui-list" id="f_reply_' + c + '">\n<li class="mdui-list-item mdui-ripple">\n<div class="mdui-list-item-avatar"><a href="../user/?') + (d + '"><img src="' + g + '"></a></div>\n');
	a += '<div class="mdui-list-item-content">\n';
	a += '<div class="mdui-list-item-title"><a href="../user/?' + d + '">' + h + '</a> <small>回复了 <a href="?tid=' + e + "&arg=rep_" + Math.random() + "#f_reply_" + k + '">评论</a> / <a href="javascript:fs_2reply_editor(\'' + c + "', '" + e + '\');" style="color: #555">回复</a></small></div>\n';
	a += '<div class="mdui-list-item-text mdui-list-item-one-line"><span class="mdui-text-color-theme-text">发表于 ' + l + "</span></div>\n";
	a += "</div>\n";
	a += "</li>\n";
	a += '<li class="mdui-divider-inset mdui-m-y-0"></li>\n';
	a += "</ul>\n";
	a = $("#" + b).hasClass("forum_reply_tag") ? a + ('<p class="forum_reply2_tag" id="f_reply_' + c + '_content">' + f + "</p>\n") : a + ('<p id="f_reply_' + c + '_content">' + f + "</p>\n");
	a += "</div>\n";
	$("#" + b).append(a)
};

function fs_reply_highlight(a) {
	a = window.location.hash; - 1 < a.indexOf("#f_reply_") && $(a)[0] && ($(window.location.hash + " li").css("background", "rgba(0,0,0,.08)"), $(window.location.hash).css("background", "#fff"))
};

function fs_2reply_editor(b, c) {
	var a = '<div class="mdui-dialog" id="reply_dialog_' + b + '">\n<div class="mdui-dialog-title" style="padding-bottom: 0">回复</div>\n<div class="mdui-dialog-content">\n';
	a = a + ('<form action="./reply/" method="post" class="mdui-textfield" id="reply_dialog_form_' + b + '">\n<input type="hidden" name="tid" value="') + (c + '">\n<input type="hidden" name="rid" value="') + (b + '">\n<textarea placeholder="输入回复内容..." name="reply" class="mdui-textfield-input" rows="4"></textarea>\n');
	a += "<br>\n";
	a += "<i>二级回复不会解析 BBCode 格式。</i>\n";
	a += "</form>\n";
	a += "</div>\n";
	a += '<div class="mdui-dialog-actions">\n';
	a += '<button class="mdui-btn mdui-ripple" mdui-dialog-cancel>关闭</button>\n';
	a += '<button class="mdui-btn mdui-ripple" onclick="document.getElementById(\'reply_dialog_form_' + b + "').submit();\">提交</button>\n</div>\n";
	a += "</div>\n";
	0 < $("#reply_dialog_" + b).length || $("body").append(a);
	(new mdui.Dialog("#reply_dialog_" + b)).open()
};
