<?php

namespace Newball\Common\Entity;

/**
 * Classe de base des entités distinctes
 */
abstract class Entity implements EntityI {
	abstract function getId(): mixed;
}