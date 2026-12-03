<?php
/**
 * Volcanus libraries for PHP 8.3~
 *
 * @copyright k-holy <k.holy74@gmail.com>
 * @license The MIT License (MIT)
 */

namespace Volcanus\SynchronizerToken\Storage;

/**
 * トークンストレージインタフェース
 *
 * @author k-holy <k.holy74@gmail.com>
 */
interface StorageInterface
{

    /**
     * 属性値を返します。
     *
     * @return array 属性値
     */
    public function getAttributes(): array;

    /**
     * 属性値を保存します。
     * 引数を省略した場合は現在の属性値を保存し、指定した場合は空の配列でもその値で置き換えます。
     *
     * @param array $attributes 属性値
     * @return StorageInterface
     */
    public function save(array $attributes = []): StorageInterface;

}
