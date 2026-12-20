<?php
/**
 * لایه محتوا — معادل src/lib/content.js
 */

require_once __DIR__ . '/repo.php';

function loadContent(bool $draft = false): array {
    $active = !$draft;

    $settings   = getSettings();
    $profile    = getProfile();
    $categories = listRows('categories', $active);
    $skills     = listRows('skills', $active);
    $experience = listRows('experience', $active);
    $education  = listRows('education', $active);
    $courses    = listRows('courses', $active);
    $projects   = listRows('projects', $active);
    $social     = listRows('social', $active);
    $languages  = listRows('languages', $active);

    $categoryById = [];
    foreach ($categories as $c) $categoryById[(int)$c['id']] = $c;

    $skillsWithCategory = array_map(function ($s) use ($categoryById) {
        $s['level'] = (int)($s['level'] ?? 0);
        $s['category'] = $categoryById[(int)$s['category_id']] ?? null;
        return $s;
    }, $skills);

    $skillGroups = [];
    foreach ($categories as $category) {
        $items = array_values(array_filter(
            $skillsWithCategory,
            fn($s) => (int)$s['category_id'] === (int)$category['id']
        ));
        if (count($items) > 0) {
            $skillGroups[] = array_merge($category, ['items' => $items]);
        }
    }
    $ungrouped = array_values(array_filter($skillsWithCategory, fn($s) => $s['category'] === null));
    if (count($ungrouped) > 0) {
        $skillGroups[] = ['id' => 0, 'title' => 'سایر مهارت‌ها', 'title_en' => 'Other', 'icon' => 'grid', 'items' => $ungrouped];
    }

    $decoratedProjects = array_map(function ($p) {
        $p['techList'] = splitList($p['tech']);
        $p['featureList'] = splitLines($p['features']);
        $p['statusLabel'] = $p['status'] === 'live' ? 'در دسترس' : ($p['status'] === 'demo' ? 'نمایشی' : 'آرشیو');
        return $p;
    }, $projects);

    $decoratedExperience = array_map(function ($item) {
        $item['highlightList'] = splitLines($item['highlights']);
        $item['tagList'] = splitList($item['tags']);
        return $item;
    }, $experience);

    $stats = json_decode((string)($profile['stats'] ?? '[]'), true);
    if (!is_array($stats)) $stats = [];
    $profile['stats'] = $stats;

    return [
        'settings'   => $settings,
        'profile'    => $profile,
        'categories' => $categories,
        'skillGroups' => $skillGroups,
        'experience' => $decoratedExperience,
        'education'  => $education,
        'courses'    => $courses,
        'projects'   => $decoratedProjects,
        'social'     => $social,
        'languages'  => $languages,
    ];
}

/** آمار خلاصه برای داشبورد پنل مدیریت. */
function loadDashboard(): array {
    $count = function (string $short, string $extra = '') {
        return (int)qScalar('SELECT COUNT(*) FROM ' . t($short) . ' ' . $extra);
    };
    return [
        'projects'       => $count('projects'),
        'projectsActive' => $count('projects', 'WHERE is_active = 1'),
        'skills'         => $count('skills'),
        'experience'     => $count('experience'),
        'education'      => $count('education'),
        'courses'        => $count('courses'),
        'social'         => $count('social_links'),
        'languages'      => $count('languages'),
    ];
}
