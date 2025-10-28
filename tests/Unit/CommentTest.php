<?php

namespace Tests\Unit;

use App\Src\Entities\Transaction\Comment;
use PHPUnit\Framework\TestCase;

class CommentTest extends TestCase
{
    public function test_can_create_comment_with_valid_value(): void
    {
        $comment = new Comment($value = 'Покупка подписки');
        $this->assertSame($value, $comment->getValue());
    }

    public function test_can_create_comment_with_null_value(): void
    {
        $comment = new Comment(null);
        $this->assertNull($comment->getValue());
    }

    public function test_throws_exception_when_comment_is_too_long(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Comment(str_repeat('a', 51));
    }

    public function test_throws_exception_when_comment_is_empty_string(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Comment('');
    }
}
