function fv_create_insertAvatar(a) {
	var b = prompt("请输入图片URL（不多于80个字符）");
	null != b && (80 < b.length || 1 > b.length ? (alert("字符长度错误，请重新填写"), fv_create_insertAvatar(a)) : $("#" + a).attr("src", b))
}

function fv_create_delProp(a) {
	$(document.getElementById("fv_create_prop_cache_" + a)).remove()
}

function fv_create_addProp(a) {
	if (50 < $("." + a + " ul li").length) alert("最多只能添加50个属性");
	else {
		var b = Math.random();
		$("." + a + " ul").append('<li id="fv_create_prop_cache_' + b + '"><input class="x_first" placeholder="名称" maxlength="15">：<input class="x_second" placeholder="属性值" maxlength="80"><a href="javascript:fv_create_delProp(\'' + b + '\');" title="删除属性"><img src="../../main/img/forum_delete.png" class="x_del"></a></li>')
	}
}

function fv_create_selectType(a, b) {
	$("." + a + " div").removeClass("vbaike_scanner_type_unselect");
	$("." + a + " div").removeClass("vbaike_scanner_type_select");
	$("." + a + " div").addClass("vbaike_scanner_type_unselect");
	$("#vbaike_scanner_option_" + b).removeClass("vbaike_scanner_type_unselect");
	$("#vbaike_scanner_option_" + b).addClass("vbaike_scanner_type_select")
};

function fv_create_insertLink(a) {
	var b = prompt("请输入链接地址");
	if (null != b && 0 < b.length) {
		var d = prompt("请输入注释文字");
		if (null != d && 0 < d.length) {
			var c = Math.random(),
				e = '<li id="fv_create_link_cache_' + c + '"><a href="#" target="_blank">TEXT</a><img src="../../main/img/forum_delete.png" style="cursor: pointer; padding-left: 5px; vertical-align: middle" onclick="fv_create_delLink(\'' + c + "', '" + a + "');\" title=\"删除引用链接\"></li>";
			0 < $("." + a + " li").length ? $("." + a).append(e) : $("." + a).html(e);
			$(document.getElementById("fv_create_link_cache_" + c)).children("a").attr("href", b);
			$(document.getElementById("fv_create_link_cache_" + c)).children("a").text(d)
		}
	}
}
function fv_create_delLink(a, b) {
	1 < $("." + b + " li").length ? $(document.getElementById("fv_create_link_cache_" + a)).remove() : $("." + b).html('<div class="vbaike_create_link_empty">\n暂无外部链接引用。<br>\n添加外部链接引用可让浏览者获取该微百科的更多相关信息。</div>')
};

function fv_create_buildSubmit(d, e, f, g, h, k) {
	$("#fv_create_post_title").val($("#" + d).val());
	$("#fv_create_post_avatar").val($("#" + e).attr("src"));
	var a = 0;
	$("." + f + " .vbaike_scanner_type_select").each(function() {
		a = $(this).children("small").text()
	});
	$("#fv_create_post_type").val(a);
	$("#fv_create_post_content").val($("#" + g).val());
	var b = "";
	$("." + h + " li").each(function() {
		b += "[propName]" + $(this).children(".x_first").val() + "[/propName][propValue]" + $(this).children(".x_second").val() + "[/propValue]"
	});
	$("#fv_create_post_prop").val(b);
	var c = "";
	$("." + k + " li").each(function() {
		c += "[uvali=" + encodeURIComponent($(this).children("a").attr("href")) + "]" + $(this).children("a").text() + "[/uvali]"
	});
	$("#fv_create_post_link").val(c);
};
