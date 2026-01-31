<?php
namespace Composer;

class ClassLoader {
    private $prefixes = array();
    private $fallbackDirs = array();
    private $classMap = array();

    public function addPsr4($prefix, $paths, $prepend = false) {
        if (!$prefix) {
            if ($prepend) {
                $this->fallbackDirs = array_merge((array) $paths, $this->fallbackDirs);
            } else {
                $this->fallbackDirs = array_merge($this->fallbackDirs, (array) $paths);
            }
            return;
        }

        $prefix = '\\' . trim($prefix, '\\') . '\\';
        if ($prepend) {
            $this->prefixes[$prefix] = array_merge((array) $paths, isset($this->prefixes[$prefix]) ? $this->prefixes[$prefix] : array());
        } else {
            $this->prefixes[$prefix] = array_merge(isset($this->prefixes[$prefix]) ? $this->prefixes[$prefix] : array(), (array) $paths);
        }
    }

    public function register($prepend = false) {
        spl_autoload_register(array($this, 'loadClass'), true, $prepend);
    }

    public function loadClass($class) {
        if ($file = $this->findFile($class)) {
            include $file;
            return true;
        }
    }

    public function findFile($class) {
        if ('\\' === $class[0]) {
            $class = substr($class, 1);
        }

        if (isset($this->classMap[$class])) {
            return $this->classMap[$class];
        }

        return $this->findFileWithExtension($class, '.php');
    }

    private function findFileWithExtension($class, $ext) {
        $logicalPathPsr4 = strtr($class, '\\', DIRECTORY_SEPARATOR) . $ext;

        foreach ($this->prefixes as $prefix => $paths) {
            if (0 === strpos($class, $prefix)) {
                foreach ($paths as $path) {
                    $file = $path . DIRECTORY_SEPARATOR . strtr(substr($class, strlen($prefix)), '\\', DIRECTORY_SEPARATOR) . $ext;
                    if (is_file($file)) {
                        return $file;
                    }
                }
            }
        }

        foreach ($this->fallbackDirs as $dir) {
            $file = $dir . DIRECTORY_SEPARATOR . $logicalPathPsr4;
            if (is_file($file)) {
                return $file;
            }
        }

        return false;
    }

    public function addClassMap(array $classMap) {
        $this->classMap = array_merge($this->classMap, $classMap);
    }
}
