<?php

namespace App\Services;

class ApiMocker
{
    protected $endpoints = [];

    public static function endpoint($path)
    {
        $instance = new self();
        $instance->path = $path;
        return new EndpointBuilder($path);
    }

    public function register($path, $method, $config)
    {
        if (!isset($this->endpoints[$path])) {
            $this->endpoints[$path] = [];
        }

        $this->endpoints[$path][$method] = $config;
    }

    public function handle($path, $method)
    {
        if (!isset($this->endpoints[$path][$method])) {
            return response()->json(['error' => 'Endpoint not found'], 404);
        }

        $config = $this->endpoints[$path][$method];

        if (isset($config['delay'])) {
            usleep($config['delay'] * 1000);
        }

        $response = $config['response'];

        if (isset($config['faker']) && is_callable($config['faker'])) {
            $faker = \Faker\Factory::create();
            $response = call_user_func($config['faker'], $faker);
        }

        $status = $config['status'] ?? 200;

        return response()->json($response, $status);
    }

    public function loadFromFile($configFile)
    {
        if (!file_exists($configFile)) {
            throw new \Exception("Config file not found: {$configFile}");
        }

        $config = json_decode(file_get_contents($configFile), true);

        foreach ($config as $path => $methods) {
            foreach ($methods as $method => $endpoint) {
                $this->register($path, $method, $endpoint);
            }
        }
    }
}

class EndpointBuilder
{
    protected $path;
    protected $method = 'GET';
    protected $response = [];
    protected $status = 200;
    protected $delay = 0;
    protected $faker = null;

    public function __construct($path)
    {
        $this->path = $path;
    }

    public function method($method)
    {
        $this->method = strtoupper($method);
        return $this;
    }

    public function response($response)
    {
        $this->response = $response;
        return $this;
    }

    public function status($status)
    {
        $this->status = $status;
        return $this;
    }

    public function delay($milliseconds)
    {
        $this->delay = $milliseconds;
        return $this;
    }

    public function faker(callable $callback)
    {
        $this->faker = $callback;
        return $this;
    }

    public function build()
    {
        return [
            'response' => $this->response,
            'status' => $this->status,
            'delay' => $this->delay,
            'faker' => $this->faker
        ];
    }
}
