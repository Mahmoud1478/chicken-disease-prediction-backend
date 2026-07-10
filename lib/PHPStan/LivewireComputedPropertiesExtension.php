<?php

declare(strict_types=1);

namespace Lib\PHPStan;

use Livewire\Attributes\Computed;
use Livewire\Component;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\MissingMethodFromReflectionException;
use PHPStan\Reflection\PropertiesClassReflectionExtension;
use PHPStan\Reflection\PropertyReflection;
use ReflectionException;

/**
 * Teaches PHPStan/Larastan about Livewire's `#[Computed]` magic: a method marked
 * `#[Computed]` on a Livewire component is readable as a property (`$this->foo`).
 *
 * Livewire 4 single-file components are anonymous classes, and PHPStan does not
 * read `@property` PHPDoc tags from anonymous classes, so this extension is the
 * only reliable way to model computed properties without touching component code.
 */
final class LivewireComputedPropertiesExtension implements PropertiesClassReflectionExtension
{
    /**
     * @throws ReflectionException
     */
    public function hasProperty(ClassReflection $classReflection, string $propertyName): bool
    {
        if (! $classReflection->isSubclassOf(Component::class)) {
            return false;
        }

        if (! $classReflection->hasNativeMethod($propertyName)) {
            return false;
        }

        $method = $classReflection->getNativeReflection()->getMethod($propertyName);

        return $method->getAttributes(Computed::class) !== [];
    }

    /**
     * @throws MissingMethodFromReflectionException
     */
    public function getProperty(ClassReflection $classReflection, string $propertyName): PropertyReflection
    {
        $method = $classReflection->getNativeMethod($propertyName);
        $returnType = $method->getVariants()[0]->getReturnType();

        return new ComputedPropertyReflection($classReflection, $returnType);
    }
}
