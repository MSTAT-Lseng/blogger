// dsmap.js
// Don't Steal My Application：不要偷走我的程序

$(function() {
	// 打印 log
	var dsmap_arrived = 'dsmap.js has arrived';
	console.log(dsmap_arrived);
	// 设置延时
	setInterval(function() {
		$("body").html("当前程序副本无法在此机器上运行。");
	}, 2000);
});
