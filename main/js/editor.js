(function(d) {
	d.fn.extend({
		insertAtCaret: function(b) {
			var a = d(this)[0];
			if (document.selection) this.focus(), document.selection.createRange().text = b, this.focus();
			else if (a.selectionStart || "0" == a.selectionStart) {
				var c = a.selectionStart,
					e = a.selectionEnd,
					f = a.scrollTop;
				a.value = a.value.substring(0, c) + b + a.value.substring(e, a.value.length);
				this.focus();
				a.selectionStart = c + b.length;
				a.selectionEnd = c + b.length;
				a.scrollTop = f
			} else this.value += b, this.focus()
		}
	})
})(jQuery);

function editorInsert(b, a) {
	switch (b) {
	case "bold":
		$("#" + a).insertAtCaret("[b][/b]");
		break;
	case "italic":
		$("#" + a).insertAtCaret("[i][/i]");
		break;
	case "underline":
		$("#" + a).insertAtCaret("[u][/u]");
		break;
	case "strikethrough":
		$("#" + a).insertAtCaret("[del][/del]");
		break;
	case "mask":
		$("#" + a).insertAtCaret("[mask][/mask]");
		break;
	case "pre":
		$("#" + a).insertAtCaret("[pre][/pre]");
		break;
	case "quote":
		$("#" + a).insertAtCaret("[quote][/quote]")
	}
};

function editorAlertInsert(b, a) {
	switch (b) {
	case "picture":
		$("#" + a).insertAtCaret("[img]" + prompt("图像链接") + "[/img]");
		break;
	case "link":
		$("#" + a).insertAtCaret("[url=" + prompt("链接地址") + "]链接注释[/url]")
	}
};

function closeEditorSelect(a, b) {
	b.is(":hover") || $(a).remove()
};

function directEditorInsert(a, b) {
	$("#" + b).insertAtCaret(a)
};

function closeEditorSelectDirect(a) {
	a.remove()
};

function editorExtraInsert(b, a, c) {
	switch (b) {
	case "fontsize":
		b = '<div class="editor_extra_select_frame" onclick="closeEditorSelect(this, $(\'.editor_extra_select_panel\'));">\n<div class="editor_extra_select_panel">\n<h2>插入字号</h2>\n<span>选择字体大小：</span>\n<ul class="x_picture">\n' + ("<li><span style=\"font-size: 12px\"><a href=\"javascript:directEditorInsert('[size=12]文本文字[/size]', '" + a + "');closeEditorSelectDirect($('.editor_extra_select_frame'));\">12px</a></span></li>\n") + ("<li><span style=\"font-size: 14px\"><a href=\"javascript:directEditorInsert('[size=14]文本文字[/size]', '" + a + "');closeEditorSelectDirect($('.editor_extra_select_frame'));\">14px</a></span></li>\n") + ("<li><span style=\"font-size: 16px\"><a href=\"javascript:directEditorInsert('[size=16]文本文字[/size]', '" + a + "');closeEditorSelectDirect($('.editor_extra_select_frame'));\">16px</a></span></li>\n") + ('<li class="x_lineheight"><span style="font-size: 20px"><a href="javascript:directEditorInsert(\'[size=20]文本文字[/size]\', \'' + a + "');closeEditorSelectDirect($('.editor_extra_select_frame'));\">20px</a></span></li>\n") + ('<li class="x_lineheight"><span style="font-size: 24px"><a href="javascript:directEditorInsert(\'[size=24]文本文字[/size]\', \'' + a + "');closeEditorSelectDirect($('.editor_extra_select_frame'));\">24px</a></span></li>\n") + ('<li class="x_lineheight"><span style="font-size: 26px"><a href="javascript:directEditorInsert(\'[size=26]文本文字[/size]\', \'' + a + "');closeEditorSelectDirect($('.editor_extra_select_frame'));\">26px</a></span></li>\n") + ('<li class="x_lineheight"><span style="font-size: 32px"><a href="javascript:directEditorInsert(\'[size=32]文本文字[/size]\', \'' + a + "');closeEditorSelectDirect($('.editor_extra_select_frame'));\">32px</a></span></li>\n") + ('<li class="x_lineheight"><span style="font-size: 36px"><a href="javascript:directEditorInsert(\'[size=36]文本文字[/size]\', \'' + a + "');closeEditorSelectDirect($('.editor_extra_select_frame'));\">36px</a></span></li>\n") + "</ul>\n</div>\n", b += "</div>\n", $(c).after(b)
	}
};

function editorEmojiInsert(a, b) {
	a = '<div class="editor_extra_select_frame" onclick="closeEditorSelect(this, $(\'.editor_extra_select_panel\'));">\n<div class="editor_extra_select_panel">\n<h2>插入表情</h2>\n' + ("<a href=\"javascript:directEditorInsert('(emoji01)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_01">(emoji01)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji02)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_02">(emoji02)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji03)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_03">(emoji03)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji04)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_04">(emoji04)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji05)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_05">(emoji05)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji06)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_06">(emoji06)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji07)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_07">(emoji07)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji08)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_08">(emoji08)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji09)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_09">(emoji09)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji10)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_10">(emoji10)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji11)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_11">(emoji11)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji12)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_12">(emoji12)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji13)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_13">(emoji13)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji14)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_14">(emoji14)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji15)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_15">(emoji15)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji16)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_16">(emoji16)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji17)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_17">(emoji17)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji18)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_18">(emoji18)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji19)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_19">(emoji19)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji20)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_20">(emoji20)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji21)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_21">(emoji21)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji22)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_22">(emoji22)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji23)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_23">(emoji23)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji24)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_24">(emoji24)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji25)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_25">(emoji25)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji26)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_26">(emoji26)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji27)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_27">(emoji27)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji28)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_28">(emoji28)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji29)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_29">(emoji29)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji30)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_30">(emoji30)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji31)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_31">(emoji31)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji32)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_32">(emoji32)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji33)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_33">(emoji33)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji34)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_34">(emoji34)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji35)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_35">(emoji35)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji36)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_36">(emoji36)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji37)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_37">(emoji37)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji38)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_38">(emoji38)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji39)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_39">(emoji39)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji40)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_40">(emoji40)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji41)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_41">(emoji41)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji42)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_42">(emoji42)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji43)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_43">(emoji43)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji44)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_44">(emoji44)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji45)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_45">(emoji45)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji46)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_46">(emoji46)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji47)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_47">(emoji47)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji48)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_48">(emoji48)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji49)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_49">(emoji49)</a>\n') + ("<a href=\"javascript:directEditorInsert('(emoji50)', '" + a + '\');" class="editor_emoji_style editor_emoji_style_50">(emoji50)</a>\n') + "</div>\n</div>\n";
	$(b).after(a)
};

function editorMusicInsert(a, b) {
	a = '<div class="editor_extra_select_frame" onclick="closeEditorSelect(this, $(\'.editor_extra_select_panel\'));">\n<div class="editor_extra_select_panel">\n<h2>插入音乐</h2>\n<span>音频链接：</span>\n<input type="text" class="x_music">\n' + ("<a href=\"javascript:editorMusicInsertSurface($('.x_music').val(), '" + a + "');closeEditorSelectDirect($('.editor_extra_select_frame'));\" class=\"x_music_submit\">插入</a>\n") + '<span class="x_music_hint">提示：目前仅支持网易云音乐的特殊音源支持。其它链接将作为音频直链处理。</span>\n</div>\n';
	a += "</div>\n";
	b.after(a)
};

function editorMusicInsertSurface(a, b) {
	-1 < a.indexOf("music.163.com/#/song?id=") ? (a += "&spm=mstat_tracker", directEditorInsert("[yuncun]" + a.substring(a.indexOf("?id=") + 4, a.indexOf("&spm=mstat_tracker")) + "[/yuncun]", b)) : directEditorInsert("[music]" + a + "[/music]", b)
};

function editorVideoInsert(a, b) {
	b.after('<div class="editor_extra_select_frame" onclick="closeEditorSelect(this, $(\'.editor_extra_select_panel\'));">\n<div class="editor_extra_select_panel">\n<h2>插入视频</h2>\n<div class="x_center">\n<span class="x_media_icon">视频</span>\n<div></div>\n<input type="text" class="x_video" placeholder="输入视频直链">\n' + ("<a href=\"javascript:directEditorInsert('[video]' + $('.x_video').val() + '[/video]', '" + a + "');closeEditorSelectDirect($('.editor_extra_select_frame'));\" class=\"x_video_submit\">插入</a>\n") + '<span class="x_video_hint">提示：视频格式推荐为MP4，以保证绝大多数浏览器都可兼容。</span>\n</div>\n</div>\n</div>\n')
};
