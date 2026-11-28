<?php

function order_drink( $name, $age, $drink, $ice, $min_age ) {
	if ( $age >= $min_age ) {
		if ( 'water' == $drink ) {
			if ( true == $ice ) {
				$result = $name . ' can drink water with ice';
			} else {
				$result = $name . ' can drink water';
			}
		} elseif ( 'juice' == $drink ) {
			if ( true == $ice ) {
				$result = $name . ' can drink juice with ice';
			} else {
				$result = $name . ' can drink juice';
			}
		} else {
			if ( 'beer' == $drink ) {
				if ( true == $ice ) {
					$result = $name . ' can drink beer with ice';
				} else {
					$result = $name . ' can drink beer';
				}
			} elseif ( 'whiskey' == $drink ) {
				if ( true == $ice ) {
					$result = $name . ' can drink whiskey with ice';
				} else {
					$result = $name . ' can drink whiskey';
				}
			} else {
				$result = 'Unknown drink';
			}
		}
	} else {
		if ( 'beer' == $drink ) {
			$result = $name . " can't drink beer";
		} elseif ( 'whiskey' == $drink ) {
			$result = $name . " can't drink whiskey";
		} else {
			if ( 'water' == $drink ) {
				if ( true == $ice ) {
					$result = $name . ' can drink water with ice';
				} else {
					$result = $name . ' can drink water';
				}
			} else {
				if ( 'juice' == $drink ) {
					if ( true == $ice ) {
						$result = $name . ' can drink juice with ice';
					} else {
						$result = $name . ' can drink juice';
					}
				} else {
					$result = 'Unknown drink';
				}
			}
		}
	}

	return $result;
}



$tests = array(
	array( array( 'John', 25, 'whiskey', true, 18 ), 'John can drink whiskey with ice' ),
	array( array( 'Mary', 12, 'water', false, 18 ), 'Mary can drink water' ),
	array( array( 'Bob', 16, 'beer', false, 18 ), "Bob can't drink beer" ),
	array( array( 'Alice', 15, 'juice', true, 18 ), 'Alice can drink juice with ice' ),
	array( array( 'Peter', 18, 'beer', false, 18 ), 'Peter can drink beer' ),
	array( array( 'David', 20, 'whiskey', true, 21 ), "David can't drink whiskey" ),
	array( array( 'Anna', 30, 'coffee', false, 18 ), 'Unknown drink' ),
	array( array( 'Sam', 25, 'water', true, 18 ), 'Sam can drink water with ice' ),
	array( array( 'Sam', 25, 'water', false, 18 ), 'Sam can drink water' ),
	array( array( 'Sam', 25, 'juice', true, 18 ), 'Sam can drink juice with ice' ),
	array( array( 'Sam', 25, 'juice', false, 18 ), 'Sam can drink juice' ),
	array( array( 'Sam', 25, 'beer', true, 18 ), 'Sam can drink beer with ice' ),
	array( array( 'Sam', 25, 'whiskey', false, 18 ), 'Sam can drink whiskey' ),
	array( array( 'Sam', 17, 'water', true, 18 ), 'Sam can drink water with ice' ),
	array( array( 'Sam', 17, 'juice', false, 18 ), 'Sam can drink juice' ),
	array( array( 'Sam', 17, 'beer', true, 18 ), "Sam can't drink beer" ),
	array( array( 'Sam', 17, 'coffee', false, 18 ), 'Unknown drink' ),
	array( array( 'Sam', 21, 'whiskey', false, 21 ), 'Sam can drink whiskey' ),
);

$passed_count = 0;
foreach ( $tests as [$arguments, $expected] ) {
	if ( order_drink( ...$arguments ) === $expected ) {
		++$passed_count;
	}
}

function escape( $value ) {
	return htmlspecialchars( $value, ENT_QUOTES, 'UTF-8' );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Drink order tests</title>
	<style>
		* { box-sizing: border-box; }
		body { margin: 0; padding: .75rem; font: 16px system-ui, sans-serif; background: #f1f5f9; color: #1e293b; }
		main { max-width: 1800px; margin: auto; }
		h1 { margin: 0 0 .2rem; font-size: 2rem; }
		.intro { color: #64748b; margin: 0 0 .6rem; }
		.tests { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .35rem; }
		.test { display: grid; grid-template-columns: 3.5rem minmax(0, 1fr); gap: .6rem; align-items: start; padding: .4rem .6rem; border-radius: .5rem; background: white; box-shadow: 0 2px 8px #0f172a0d; }
		.status { font-weight: bold; }
		.pass { color: #15803d; }
		.fail { color: #b91c1c; }
		.details { min-width: 0; }
		.inputs { color: #64748b; font-size: .85em; }
		.actual { color: #b91c1c; }
	</style>
</head>
<body>
<main>
	<h1>Drink order tests</h1>
	<p class="intro"><?php echo $passed_count; ?> of <?php echo count( $tests ); ?> tests passed</p>
	<div class="tests">
		<?php foreach ( $tests as $index => [$arguments, $expected] ) : ?>
			<?php
			$actual = order_drink( ...$arguments );
			$passed = $actual === $expected;
			?>
			<div class="test">
				<span class="status <?php echo $passed ? 'pass' : 'fail'; ?>"><?php echo $passed ? 'PASS' : 'FAIL'; ?></span>
				<div class="details">
					<div><?php echo escape( $expected ); ?></div>
					<div class="inputs">#<?php echo $index + 1; ?> · age <?php echo $arguments[1]; ?> / minimum <?php echo $arguments[4]; ?> · <?php echo escape( $arguments[2] ); ?> · <?php echo $arguments[3] ? 'ice' : 'no ice'; ?></div>
					<?php
					if ( ! $passed ) :
						?>
						<div class="actual">Actual: <?php echo escape( $actual ); ?></div><?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</main>
</body>
</html>
