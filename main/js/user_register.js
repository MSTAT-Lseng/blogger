$(function() {
	$("#user_register_module").submit(function(a) {
		0 == $("#name").val().length || 0 == $("#pwd").val().length || 0 == $("#pwd_repeat").val().length || 0 == $("#mail").val().length ? (a.preventDefault(), alert("请补全所需信息")) : $("#pwd").val() != $("#pwd_repeat").val() && (a.preventDefault(), alert("密码校验不正确"))
	})
});
function f_usersign_checkcache(a){-1<a.indexOf("cache=disable")||(window.location.href=a+"?cache=disable")};
