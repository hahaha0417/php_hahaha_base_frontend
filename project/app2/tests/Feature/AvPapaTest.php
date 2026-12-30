<?php

namespace Tests\Feature;

use Tests\TestCase;

class AvPapaTest extends TestCase
{
    private string $file;

    protected function setUp(): void
    {
        parent::setUp();
        $this->file = sys_get_temp_dir().'/av-papa-test-'.uniqid().'/av_papa.json';
        config(['av-papa.file' => $this->file, 'av-papa.tags_file' => dirname($this->file).'/av-tags.json', 'av-papa.tags_directory' => dirname($this->file).'/av-tags', 'fb-post.tags_directory' => dirname($this->file).'/fb-tags']);
    }

    protected function tearDown(): void
    {
        if (is_file($this->file)) unlink($this->file);
        if (is_file(dirname($this->file).'/av-tags.json')) unlink(dirname($this->file).'/av-tags.json');
        if (is_dir(dirname($this->file).'/av-tags')) {
            foreach (glob(dirname($this->file).'/av-tags/{,.}*', GLOB_BRACE) ?: [] as $file) if (is_file($file)) unlink($file);
            rmdir(dirname($this->file).'/av-tags');
        }
        if (is_dir(dirname($this->file))) rmdir(dirname($this->file));
        parent::tearDown();
    }

    public function test_records_and_tags_are_stored_separately(): void
    {
        $this->post('/av_papa', ['date' => '2026-11-10', 'title' => '測試標題', 'content' => '測試內容', 'note' => '測試備註'])->assertRedirect('/av_papa?month=2026-11');
        $records = json_decode(file_get_contents($this->file), true);
        $this->assertSame('測試標題', $records[0]['title']);
        $this->get('/av_papa?month=2026-11')->assertOk()->assertSee('測試標題')->assertSee('測試內容')->assertSee('測試備註');
        $this->postJson('/av_papa/tags', ['post_id' => $records[0]['id'], 'tags' => ['回憶'], 'mode' => 'add'])->assertOk();
        $this->postJson('/av_papa/tags', ['post_id' => $records[0]['id'], 'tags' => ['美好'], 'mode' => 'add'])->assertOk()->assertJson(['tags' => ['回憶', '美好']]);
        $this->postJson('/av_papa/bulk-tags?month=2026-11&q=測試', ['tags' => ['收藏'], 'operation' => 'add'])->assertOk()->assertJson(['count' => 1]);
        $this->assertSame(['回憶' => ['2026-11' => [$records[0]['id']]], '美好' => ['2026-11' => [$records[0]['id']]], '收藏' => ['2026-11' => [$records[0]['id']]]], json_decode(file_get_contents(dirname($this->file).'/av-tags/2026-11.json'), true));
        $id = $records[0]['id'];
        $this->put('/av_papa/'.$id, ['date' => '2026-11-11', 'title' => '修改後', 'content' => '新內容', 'note' => '新備註'])->assertRedirect('/av_papa?month=2026-11');
        $updated = json_decode(file_get_contents($this->file), true)[0];
        $this->assertSame('修改後', $updated['title']);
        $this->assertArrayNotHasKey('tags', $updated);
        $this->assertSame(['回憶' => ['2026-11' => [$id]], '美好' => ['2026-11' => [$id]], '收藏' => ['2026-11' => [$id]]], json_decode(file_get_contents(dirname($this->file).'/av-tags/2026-11.json'), true));
        $this->put('/av_papa/'.$id, ['date' => '2026-12-01', 'title' => '跨月', 'content' => '', 'note' => ''])->assertRedirect('/av_papa?month=2026-12');
        $this->assertSame([], json_decode(file_get_contents(dirname($this->file).'/av-tags/2026-11.json'), true));
        $this->assertSame(['回憶' => ['2026-12' => [$id]], '美好' => ['2026-12' => [$id]], '收藏' => ['2026-12' => [$id]]], json_decode(file_get_contents(dirname($this->file).'/av-tags/2026-12.json'), true));
        $this->delete('/av_papa/'.$id, ['month' => '2026-12'])->assertRedirect('/av_papa?month=2026-12');
        $this->assertSame([], json_decode(file_get_contents($this->file), true));
        $this->assertSame([], json_decode(file_get_contents(dirname($this->file).'/av-tags/2026-12.json'), true));
    }

    public function test_searches_fb_and_av_posts_and_tags_by_source(): void
    {
        mkdir(dirname($this->file));
        $fbDir = dirname($this->file);
        config(['fb-post.directory' => $fbDir, 'fb-post.tags_file' => $fbDir.'/fb-tags.json']);
        $csv = fopen($fbDir.'/posts-2026-11.csv', 'w');
        fputcsv($csv, ['貼文 ID', '發布時間', '文字', '貼文網址', '媒體資料 JSON'], ',', '"', '');
        fputcsv($csv, ['101', '2026-11-10T10:00:00', 'FB文章', '', '[]'], ',', '"', '');
        fclose($csv);
        file_put_contents($fbDir.'/fb-tags.json', json_encode(['FB標籤' => ['101']], JSON_UNESCAPED_UNICODE));
        file_put_contents($this->file, json_encode([['id' => '202', 'date' => '2026-11-11T10:00:00', 'title' => 'AV標題', 'content' => 'AV文章', 'note' => 'AV備註', 'tags' => ['AV標籤']]], JSON_UNESCAPED_UNICODE));
        try {
            foreach ([['fb', 'post', 'FB文章', '101'], ['fb', 'tag', 'FB標籤', '101'], ['av', 'post', 'AV備註', '202'], ['av', 'tag', 'AV標籤', '202']] as [$source, $type, $query, $id]) {
                $this->get('/av_papa?'.http_build_query(['month' => '2026-11', 'source' => $source, 'search_type' => $type, 'q' => $query]))
                    ->assertOk()->assertViewHas('posts', fn ($posts) => count($posts) === 1 && $posts[0]['id'] === $id);
            }
            $this->get('/av_papa?month=2026-11&source=fb')->assertOk()->assertViewHas('posts', fn ($posts) => count($posts) === 1 && $posts[0]['id'] === '101');
            $this->get('/av_papa?month=2026-11&source=av')->assertOk()->assertViewHas('posts', fn ($posts) => count($posts) === 1 && $posts[0]['id'] === '202');
        } finally {
            unlink($fbDir.'/posts-2026-11.csv');
            unlink($fbDir.'/fb-tags.json');
        }
    }

    public function test_day_bulk_tags_only_update_selected_records_on_that_day(): void
    {
        mkdir(dirname($this->file));
        file_put_contents($this->file, json_encode([
            ['id' => '101', 'date' => '2026-11-02T10:00:00', 'title' => 'A', 'content' => '', 'note' => ''],
            ['id' => '102', 'date' => '2026-11-02T11:00:00', 'title' => 'B', 'content' => '', 'note' => ''],
            ['id' => '103', 'date' => '2026-11-03T10:00:00', 'title' => 'C', 'content' => '', 'note' => ''],
        ]));
        $payload = ['day' => '2026-11-02', 'ids' => ['101', '103'], 'operation' => 'add', 'tags' => ['局部']];
        $this->postJson('/av_papa/bulk-tags?month=2026-11', $payload)->assertOk()->assertJson(['count' => 1]);
        $tags = json_decode(file_get_contents(dirname($this->file).'/av-tags/2026-11.json'), true);
        $this->assertSame(['101'], $tags['局部']['2026-11']);
        $payload['operation'] = 'remove';
        $this->postJson('/av_papa/bulk-tags?month=2026-11', $payload)->assertOk()->assertJson(['count' => 1]);
    }

    public function test_multiple_tag_search_supports_or_and_and(): void
    {
        mkdir(dirname($this->file));
        config(['fb-post.directory' => dirname($this->file), 'fb-post.tags_file' => dirname($this->file).'/missing-fb-tags.json']);
        file_put_contents($this->file, json_encode([
            ['id' => '101', 'date' => '2026-11-02T10:00:00', 'title' => 'A', 'content' => '', 'note' => '', 'tags' => ['alpha', 'beta']],
            ['id' => '102', 'date' => '2026-11-02T11:00:00', 'title' => 'B', 'content' => '', 'note' => '', 'tags' => ['alpha']],
        ]));
        $this->get('/av_papa?month=2026-11&source=av&search_type=tag&q=alpha%2Cbeta')
            ->assertOk()->assertViewHas('posts', fn ($posts) => count($posts) === 2);
        $this->get('/av_papa?month=2026-11&source=av&search_type=tag&q=alpha%2Cbeta&tag_logic=and')
            ->assertOk()->assertViewHas('posts', fn ($posts) => count($posts) === 1 && $posts[0]['id'] === '101');
        $response = $this->get('/av_papa?month=2026-11&source=av&search_type=tag&q=alpha%2Cbeta&tag_logic=and&show_all=1')->assertOk()
            ->assertViewHas('posts', fn ($posts) => count($posts) === 2 && count(array_filter($posts, fn ($post) => $post['matches'])) === 1);
        preg_match_all('/<article class="calendar-post(.*?)<\/article>/s', $response->getContent(), $articles);
        $unmatched = array_values(array_filter($articles[0], fn ($article) => ! str_contains($article, 'calendar-post match')));
        $this->assertCount(1, $unmatched);
        $this->assertStringNotContainsString('<mark class="highlight">', $unmatched[0]);
    }
}
