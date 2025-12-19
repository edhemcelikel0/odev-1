<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Codeigniter Kursu</title>

	<style type="text/css">

	::selection { background-color: #E13300; color: white; }
	::-moz-selection { background-color: #E13300; color: white; }

	body {
		background-color: #fff;
		margin: 40px;
		font: 13px/20px normal Helvetica, Arial, sans-serif;
		color: #4F5155;
	}

	a {
		color: #003399;
		background-color: transparent;
		font-weight: normal;
		text-decoration: none;
	}

	a:hover {
		color: #97310e;
	}

	h1 {
		color: #444;
		background-color: transparent;
		border-bottom: 1px solid #D0D0D0;
		font-size: 19px;
		font-weight: normal;
		margin: 0 0 14px 0;
		padding: 14px 15px 10px 15px;
	}

	code {
		font-family: Consolas, Monaco, Courier New, Courier, monospace;
		font-size: 12px;
		background-color: #f9f9f9;
		border: 1px solid #D0D0D0;
		color: #002166;
		display: block;
		margin: 14px 0 14px 0;
		padding: 12px 10px 12px 10px;
	}

	#body {
		margin: 0 15px 0 15px;
		min-height: 96px;
	}

	p {
		margin: 0 0 10px;
		padding:0;
	}

	p.footer {
		text-align: right;
		font-size: 11px;
		border-top: 1px solid #D0D0D0;
		line-height: 32px;
		padding: 0 10px 0 10px;
		margin: 20px 0 0 0;
	}

	#container {
		margin: 10px;
		border: 1px solid #D0D0D0;
		box-shadow: 0 0 8px #D0D0D0;
	}
	</style>
</head>
<body>

<div id="container">
	<h1>Kullanıcı Kayıt Formu</h1>

	<div id="body">
		<p>Lütfen aşağıdaki formu eksiksiz doldurunuz.</p>

		<form action="<?php echo base_url("users/save") ?>" method="POST" >

		<code>
			<label for="">İsim</label>
			<input type="text" name="name" placeholder="Lütfen isminizi giriniz."
			id="name">
		</code>

		<code>
			<label for="">Soy İsim</label>
			<input type="text" name="surname" placeholder="Lütfen soy isminizi giriniz."
			id="surname">
		</code>
		<code>
			<label for="">E-mail</label>
			<input type="text" name="email" placeholder="ornek@mail.com"
			id="email"> 
		</code>

		<code>
			<label for="">Şifre</label>
			<input type="password" name="password" placeholder="********"
			id="pass">
		</code>

		<code>
			<label for="">Yeniden Şifre</label>
			<input type="password" name="re-password"
			id="re-pass" placeholder="********">
		</code>

		
		<input type="submit" value="Kullanıcı Kaydet" >






		</form>


	</div>

	<p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
</div>

</body>
</html>
