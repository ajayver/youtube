<?php

$age = 'test';


function can_drink( $age ) {
	if ( is_numeric( $age ) ) {
		if ( $age > 0 ) {
			if ( $age < 18 ) {
				return 'No';
			} elseif ( $age < 21 ) {
				return 'Not in the US';
			} else {
				return 'Yes';
			}
		} else {
			return 'Age can not be negative';
		}
	} else {
		return 'Age should be a number';
	}
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Can you drink?</title>
	<style>
		* { box-sizing: border-box; }
		body {
			min-height: 100vh;
			margin: 0;
			display: grid;
			place-items: center;
			padding: 24px;
			font-family: system-ui, sans-serif;
			color: #172554;
			background: linear-gradient(135deg, #eff6ff, #e0e7ff);
		}
		main {
			width: min(100%, 480px);
			padding: 56px 32px;
			text-align: center;
			background: white;
			border-radius: 24px;
			box-shadow: 0 20px 60px rgba(30, 64, 175, 0.12);
		}
		.icon { font-size: 3rem; }
		h1 { margin: 16px 0 8px; font-size: clamp(2rem, 6vw, 3rem); }
		p { margin: 0; color: #64748b; line-height: 1.6; }
	</style>
</head>
<body>
	<main>
		<div class="icon" aria-hidden="true">🍺</div>
		<h1><?php echo htmlspecialchars( can_drink( $age ), ENT_QUOTES, 'UTF-8' ); ?></h1>
		<p>Checking a person aged <?php echo $age; ?></p>
	</main>
</body>
</html>