--TEST--
unregister_shutdown_function()
--FILE--
<?php

class C {
    function handle() { echo "C::handle\n"; }
    static function handleStatic() { echo "C::handleStatic\n"; }
}

class Invokable {
    public function __invoke() {
        echo "Invokable\n";
    }
}

function foo() { echo "foo\n"; }
function bar() { echo "bar\n"; }

echo "Test 1: Unregister non-existent function (empty list)\n";
var_dump(unregister_shutdown_function('foo'));
var_dump(count(get_shutdown_functions()));

echo "\nTest 2: Register and unregister function string\n";
register_shutdown_function('foo');
var_dump(count(get_shutdown_functions()));
var_dump(unregister_shutdown_function('foo'));
var_dump(count(get_shutdown_functions()));

echo "\nTest 3: Register multiple, unregister specific one\n";
register_shutdown_function('foo');
register_shutdown_function('bar');
register_shutdown_function('foo', 'arg1');
var_dump(count(get_shutdown_functions()));
var_dump(unregister_shutdown_function('foo')); // Should remove first 'foo'
var_dump(count(get_shutdown_functions()));
$funcs = get_shutdown_functions();
var_dump($funcs[0]['function'] === 'bar');
var_dump($funcs[1]['function'] === 'foo');
var_dump($funcs[1]['args']);

echo "\nTest 4: Unregister non-matching function (non-empty list)\n";
function different() { echo "different\n"; }
var_dump(unregister_shutdown_function('different'));
var_dump(count(get_shutdown_functions()));

echo "\nTest 5: Static method array\n";
register_shutdown_function([C::class, 'handleStatic']);
var_dump(count(get_shutdown_functions()));
var_dump(unregister_shutdown_function([C::class, 'handleStatic']));
var_dump(count(get_shutdown_functions()));

echo "\nTest 6: Static method string (normalized to array)\n";
register_shutdown_function('C::handleStatic');
var_dump(count(get_shutdown_functions()));
// Since 'C::handleStatic' is normalized to [C::class, 'handleStatic'], test both forms
var_dump(unregister_shutdown_function('C::handleStatic'));
var_dump(count(get_shutdown_functions()));

echo "\nTest 7: Instance method\n";
$obj = new C();
register_shutdown_function([$obj, 'handle']);
var_dump(count(get_shutdown_functions()));
var_dump(unregister_shutdown_function([$obj, 'handle']));
var_dump(count(get_shutdown_functions()));

echo "\nTest 8: Closure\n";
$closure = function() { echo "closure\n"; };
register_shutdown_function($closure);
var_dump(count(get_shutdown_functions()));
var_dump(unregister_shutdown_function($closure));
var_dump(count(get_shutdown_functions()));

echo "\nTest 9: Invokable object\n";
$invokable = new Invokable();
register_shutdown_function($invokable);
var_dump(count(get_shutdown_functions()));
var_dump(unregister_shutdown_function($invokable));
var_dump(count(get_shutdown_functions()));

echo "\nTest 10: First class callable\n";
$callable = (new C())->handle(...);
register_shutdown_function($callable);
var_dump(count(get_shutdown_functions()));
var_dump(unregister_shutdown_function($callable));
var_dump(count(get_shutdown_functions()));

echo "\nTest 11: Clear remaining functions\n";
$funcs = get_shutdown_functions();
foreach ($funcs as $func) {
    unregister_shutdown_function($func['function']);
}
var_dump(count(get_shutdown_functions()));

echo "\nTest 12: Register final function for execution test\n";
register_shutdown_function(function() { echo "Final shutdown function executed\n"; });
var_dump(count(get_shutdown_functions()));

?>
==DONE==
--EXPECT--
Test 1: Unregister non-existent function (empty list)
bool(false)
int(0)

Test 2: Register and unregister function string
int(1)
bool(true)
int(0)

Test 3: Register multiple, unregister specific one
int(3)
bool(true)
int(2)
bool(true)
bool(true)
array(1) {
  [0]=>
  string(4) "arg1"
}

Test 4: Unregister non-matching function (non-empty list)
bool(false)
int(2)

Test 5: Static method array
int(3)
bool(true)
int(2)

Test 6: Static method string (normalized to array)
int(3)
bool(true)
int(2)

Test 7: Instance method
int(3)
bool(true)
int(2)

Test 8: Closure
int(3)
bool(true)
int(2)

Test 9: Invokable object
int(3)
bool(true)
int(2)

Test 10: First class callable
int(3)
bool(true)
int(2)

Test 11: Clear remaining functions
int(0)

Test 12: Register final function for execution test
int(1)
==DONE==
Final shutdown function executed