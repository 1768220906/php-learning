<?php

namespace App\Exceptions\Category;

use RuntimeException;

class CategoryHasProductsException extends RuntimeException
{
  public function __construct()
  {
    parent::__construct('该分类下仍有商品，无法删除');
  }
}
