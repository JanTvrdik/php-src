--TEST--
get_shutdown_functions()
--FILE--
<?php

class C {
    function handle() {}
    static function handleStatic() {}
}

class Invokable {
    public function __invoke() {
    }
}

function foo() {}

echo "No shutdown functions\n";
var_dump(get_shutdown_functions());

echo "\nFunction string\n";
register_shutdown_function('foo');
$funcs = get_shutdown_functions();
var_dump(count($funcs));
var_dump($funcs[0]['function'] === 'foo');
var_dump($funcs[0]['args']);

echo "\nFunction string with arguments\n";
register_shutdown_function('foo', 'arg1', 42);
$funcs = get_shutdown_functions();
var_dump(count($funcs));
var_dump($funcs[1]['function'] === 'foo');
var_dump($funcs[1]['args']);

echo "\nStatic method array\n";
register_shutdown_function([C::class, 'handleStatic'], 'test');
$funcs = get_shutdown_functions();
var_dump(count($funcs));
var_dump($funcs[2]['function'] === [C::class, 'handleStatic']);
var_dump($funcs[2]['args']);

echo "\nStatic method string\n";
register_shutdown_function('C::handleStatic');
$funcs = get_shutdown_functions();
var_dump(count($funcs));
var_dump($funcs[3]['function'] === [C::class, 'handleStatic']);
var_dump($funcs[3]['args']);

echo "\nInstance method array\n";
register_shutdown_function([$c = new C(), 'handle'], 1, 2, 3);
$funcs = get_shutdown_functions();
var_dump(count($funcs));
var_dump($funcs[4]['function'] === [$c, 'handle']);
var_dump($funcs[4]['args']);

echo "\nFirst class callable method\n";
register_shutdown_function($f = (new C())->handle(...), 'hello');
$funcs = get_shutdown_functions();
var_dump(count($funcs));
var_dump($funcs[5]['function'] === $f);
var_dump($funcs[5]['args']);

echo "\nClosure\n";
register_shutdown_function($closure = function () {}, 'closure_arg');
$funcs = get_shutdown_functions();
var_dump(count($funcs));
var_dump($funcs[6]['function'] === $closure);
var_dump($funcs[6]['args']);

echo "\nInvokable\n";
register_shutdown_function($object = new Invokable(), ['array_arg']);
$funcs = get_shutdown_functions();
var_dump(count($funcs));
var_dump($funcs[7]['function'] === $object);
var_dump($funcs[7]['args']);

echo "\nStable return value\n";
var_dump(get_shutdown_functions() === get_shutdown_functions());

?>
==DONE==
--EXPECT--
No shutdown functions
array(0) {
}

Function string
int(1)
bool(true)
array(0) {
}

Function string with arguments
int(2)
bool(true)
array(2) {
  [0]=>
  string(4) "arg1"
  [1]=>
  int(42)
}

Static method array
int(3)
bool(true)
array(1) {
  [0]=>
  string(4) "test"
}

Static method string
int(4)
bool(true)
array(0) {
}

Instance method array
int(5)
bool(true)
array(3) {
  [0]=>
  int(1)
  [1]=>
  int(2)
  [2]=>
  int(3)
}

First class callable method
int(6)
bool(true)
array(1) {
  [0]=>
  string(5) "hello"
}

Closure
int(7)
bool(true)
array(1) {
  [0]=>
  string(11) "closure_arg"
}

Invokable
int(8)
bool(true)
array(1) {
  [0]=>
  array(1) {
    [0]=>
    string(9) "array_arg"
  }
}

Stable return value
bool(true)
==DONE==
