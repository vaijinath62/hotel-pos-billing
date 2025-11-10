<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>404 Page Not Found</title>
<style type="text/css">
body {
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	margin: 0;
	padding: 0;
	font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
	color: #333;
	min-height: 100vh;
	display: flex;
	align-items: center;
	justify-content: center;
}

.error-container {
	background: #fff;
	border-radius: 10px;
	box-shadow: 0 10px 40px rgba(0,0,0,0.2);
	padding: 40px;
	max-width: 600px;
	text-align: center;
}

h1 {
	color: #e74c3c;
	font-size: 72px;
	margin: 0;
	font-weight: 700;
}

h2 {
	color: #2c3e50;
	font-size: 24px;
	margin: 20px 0;
	font-weight: 400;
}

.message {
	color: #7f8c8d;
	font-size: 16px;
	line-height: 1.6;
	margin: 20px 0;
}

.btn {
	display: inline-block;
	padding: 12px 30px;
	background: #667eea;
	color: #fff;
	text-decoration: none;
	border-radius: 5px;
	margin-top: 20px;
	transition: background 0.3s;
}

.btn:hover {
	background: #5568d3;
}
</style>
</head>
<body>
	<div class="error-container">
		<h1>404</h1>
		<h2>Page Not Found</h2>
		<div class="message">
			<p>The page you are looking for could not be found.</p>
			<p>It may have been moved, deleted, or the URL may be incorrect.</p>
		</div>
		<a href="<?php echo base_url(); ?>" class="btn">Return to Home</a>
	</div>
</body>
</html>
