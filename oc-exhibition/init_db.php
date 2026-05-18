<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

try {
    $dsn = sprintf('mysql:host=%s;port=%s;charset=%s', DB_HOST, DB_PORT, DB_CHARSET);
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `" . DB_NAME . "`");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `characters` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `title` VARCHAR(200) DEFAULT '',
        `avatar` VARCHAR(500) DEFAULT '',
        `element` VARCHAR(50) DEFAULT '',
        `description` TEXT,
        `content` LONGTEXT,
        `sort_order` INT DEFAULT 0,
        `is_published` TINYINT(1) DEFAULT 1,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `worlds` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(200) NOT NULL,
        `subtitle` VARCHAR(300) DEFAULT '',
        `cover` VARCHAR(500) DEFAULT '',
        `description` TEXT,
        `content` LONGTEXT,
        `sort_order` INT DEFAULT 0,
        `is_published` TINYINT(1) DEFAULT 1,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `plants` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(150) NOT NULL,
        `scientific_name` VARCHAR(200) DEFAULT '',
        `image` VARCHAR(500) DEFAULT '',
        `habitat` VARCHAR(200) DEFAULT '',
        `description` TEXT,
        `content` LONGTEXT,
        `sort_order` INT DEFAULT 0,
        `is_published` TINYINT(1) DEFAULT 1,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `creatures` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(150) NOT NULL,
        `species` VARCHAR(200) DEFAULT '',
        `image` VARCHAR(500) DEFAULT '',
        `habitat` VARCHAR(200) DEFAULT '',
        `description` TEXT,
        `content` LONGTEXT,
        `sort_order` INT DEFAULT 0,
        `is_published` TINYINT(1) DEFAULT 1,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $stmt = $pdo->query("SELECT COUNT(*) FROM characters");
    if ((int)$stmt->fetchColumn() === 0) {
        $pdo->exec("INSERT INTO `characters` (`name`, `title`, `avatar`, `element`, `description`, `content`, `sort_order`) VALUES
        ('星辰·洛璃', '星之守护者', '', '光', '来自遥远星海的守护者，拥有操控星辰之力的神秘少女。她的眼眸中倒映着银河，手中握着星之权杖。', '# 星辰·洛璃\n\n## 基本信息\n\n- **姓名**: 星辰·洛璃\n- **称号**: 星之守护者\n- **元素**: 光\n- **年龄**: 外表17岁（实际未知）\n- **身高**: 162cm\n\n## 背景故事\n\n在浩瀚的星海深处，存在着一个名为「星庭」的神秘领域。洛璃是星庭选中的守护者，她的使命是维持宇宙间光与暗的平衡。\n\n她拥有一头如银河般闪耀的银白色长发，每当她施展力量时，发丝间会浮现点点星光。她的双眸如同两枚璀璨的蓝宝石，深处倒映着旋转的星云。\n\n## 能力\n\n- **星光指引**: 可以召唤星光为迷途者照亮前路\n- **星辰之盾**: 用星光凝聚护盾，抵御一切黑暗\n- **银河坠落**: 召唤流星雨攻击敌人\n\n## 性格\n\n温柔而坚定，表面看起来柔弱，内心却拥有不可动摇的意志。她喜欢在夜空下独自凝望星辰，思念遥远的故乡。', 1),
        ('苍焰·烬', '烈焰之主', '', '火', '诞生于远古火山的烈焰之子，掌控着焚尽万物的苍蓝之火。性格狂傲不羁，却有着一颗守护弱者的赤诚之心。', '# 苍焰·烬\n\n## 基本信息\n\n- **姓名**: 苍焰·烬\n- **称号**: 烈焰之主\n- **元素**: 火\n- **年龄**: 外表22岁\n- **身高**: 185cm\n\n## 背景故事\n\n烬诞生于世界尽头的「不灭火山」，那里的火焰已经燃烧了数万年。他是火焰意志的化身，从熔岩中走出，带着焚烧一切的炽热。\n\n他的火焰不是普通的红色，而是深邃的苍蓝色——那是温度达到极致时的颜色。\n\n## 能力\n\n- **苍焰风暴**: 释放蓝色火焰风暴\n- **熔岩铠甲**: 用岩浆覆盖全身形成铠甲\n- **不灭火种**: 留下一枚永远不会熄灭的火种\n\n## 性格\n\n外表狂放不羁，说话直接甚至有些粗暴，但对于同伴极为忠诚。他认为力量是用来保护而非炫耀的。', 2),
        ('翠薇·灵溪', '森之低语者', '', '木', '森林深处的精灵少女，能与一切植物对话。她的歌声能让枯木逢春，让百花绽放。', '# 翠薇·灵溪\n\n## 基本信息\n\n- **姓名**: 翠薇·灵溪\n- **称号**: 森之低语者\n- **元素**: 木\n- **年龄**: 外表15岁\n- **身高**: 155cm\n\n## 背景故事\n\n在翡翠森林的最深处，有一棵名为「世界之树」的古老巨木。灵溪就是从这棵树的树心中诞生的精灵。\n\n她与森林中的每一株花草、每一棵树木都是朋友。当她赤足奔跑在林间时，花朵会为她铺就道路，藤蔓会为她编织秋千。\n\n## 能力\n\n- **生命之歌**: 歌声能让植物快速生长\n- **藤蔓缠绕**: 操控藤蔓进行防御和攻击\n- **百花缭乱**: 同时绽放千种花朵，迷惑敌人\n\n## 性格\n\n纯真活泼，好奇心旺盛，对世界充满了善意。有时会因为太过天真而被人欺骗，但总能以乐观的心态面对一切。', 3),
        ('霜华·凝雪', '冰晶女王', '', '冰', '北境雪国的最后一位公主，指尖触碰之处皆会凝结冰霜。她冷若冰霜的外表下，藏着一颗渴望温暖的心。', '# 霜华·凝雪\n\n## 基本信息\n\n- **姓名**: 霜华·凝雪\n- **称号**: 冰晶女王\n- **元素**: 冰\n- **年龄**: 外表19岁\n- **身高**: 168cm\n\n## 背景故事\n\n凝雪是北境雪国的末代公主。在冰雪覆盖的宫殿中，她独自度过了漫长的岁月。她的国度因为一场诅咒而被永恒冰封，只有她一人得以幸免。\n\n她的泪水会凝结成世上最美的冰晶，她的呼吸会在空中绽放出雪花。\n\n## 能力\n\n- **绝对零度**: 在范围内制造极寒领域\n- **冰晶之镜**: 用冰晶反射一切魔法攻击\n- **雪国之门**: 开启通往雪国次元的传送门\n\n## 性格\n\n外表冷淡疏离，不善于表达情感。但实际上非常在意身边的人，只是不知道如何表达。在信任的人面前会露出罕见的微笑。', 4)");

        $pdo->exec("INSERT INTO `worlds` (`title`, `subtitle`, `description`, `content`, `sort_order`) VALUES
        ('星庭', '星辰的起源之地', '位于宇宙深处的神秘领域，是所有星辰力量的源头。星庭的建筑由星光凝结而成，漂浮在无尽的星海之中。', '# 星庭\n\n## 概述\n\n星庭是宇宙中最为古老的领域之一，据说是创世之初第一缕星光凝聚而成。这里居住着被称为「星之眷族」的古老种族，他们是星辰力量的守护者。\n\n## 地理\n\n星庭并非固定在某处，而是在宇宙中不断漂移。整个领域由七座巨大的星之岛屿组成，每座岛屿代表着一种星光的不同面向。\n\n### 七岛\n\n1. **晨曦岛** - 代表希望与新生的星光\n2. **正午岛** - 代表力量与荣耀的星光\n3. **暮光岛** - 代表智慧与沉思的星光\n4. **午夜岛** - 代表神秘与深邃的星光\n5. **极光岛** - 代表变幻与美丽的星光\n6. **彗星岛** - 代表速度与自由的星光\n7. **银河岛** - 星庭的中心，所有岛屿环抱的中心圣地\n\n## 文化\n\n星之眷族崇尚光明与真理，他们相信每一颗星辰都承载着一个灵魂的故事。\n\n## 重要地点\n\n- **星光回廊**: 连接七岛的星光之路\n- **观星台**: 可以观测到宇宙中所有星辰的地点\n- **星辉圣殿**: 星之眷族举行仪式的神圣场所', 1),
        ('翡翠森林', '万物生灵的摇篮', '一片广袤无垠的原始森林，是世界之树的所在地。这里生活着无数奇特的植物和生物，是生命力量的源头。', '# 翡翠森林\n\n## 概述\n\n翡翠森林是这个世界最古老的森林，据说在第一个生命诞生之前就已经存在。森林的中心矗立着世界之树，它的根系连接着整个大地的生命脉络。\n\n## 地理\n\n翡翠森林分为三个主要区域：\n\n### 外围林地\n阳光充足，树木相对稀疏，是大多数旅者能够到达的区域。\n\n### 密林深处\n树木遮天蔽日，光线昏暗，只有少数勇者敢于深入。这里生长着各种珍稀的魔法植物。\n\n### 树心圣地\n世界之树所在的核心区域，只有被森林认可的人才能进入。\n\n## 气候\n\n翡翠森林拥有独特的微气候，常年温暖湿润。森林中心的树冠会调节整个区域的气温和湿度。', 2)");

        $pdo->exec("INSERT INTO `plants` (`name`, `scientific_name`, `habitat`, `description`, `content`, `sort_order`) VALUES
        ('月光花', 'Lunaria sylvestris', '翡翠森林·密林深处', '只在月圆之夜绽放的奇异花卉。花瓣呈半透明的银白色，在月光下会发出柔和的荧光。花蜜具有治愈伤口的神奇功效。', '# 月光花\n\n## 基本信息\n\n- **名称**: 月光花\n- **学名**: Lunaria sylvestris\n- **栖息地**: 翡翠森林·密林深处\n- **花期**: 每月月圆之夜\n\n## 外观\n\n月光花的花瓣呈半透明的银白色，薄如蝉翼。每朵花有七片花瓣，呈完美的螺旋状排列。花蕊是淡金色的，在月光下会发出微弱的荧光。\n\n## 特性\n\n1. **月华吸收**: 花瓣能吸收月光精华，转化为自身的能量\n2. **治愈花蜜**: 花蜜具有强大的治愈能力\n3. **隐月形态**: 非月圆之夜会缩成花苞，隐匿于普通草木之间\n\n## 传说\n\n传说月光花是月神流下的眼泪所化，每一朵月光花中都封存着一段月神的记忆。\n\n## 采集注意\n\n- 只能在月光下采摘，日光会使其瞬间枯萎\n- 需要用银制的工具采集\n- 采集后必须保存在月光石制成的容器中', 1),
        ('星火藤', 'Ignisia stellaris', '翡翠森林·外围林地', '一种会发出星星点点火光的藤蔓植物。虽然看起来像是在燃烧，但触摸时只会感到温暖而不会灼伤。常用于制作照明和取暖用品。', '# 星火藤\n\n## 基本信息\n\n- **名称**: 星火藤\n- **学名**: Ignisia stellaris\n- **栖息地**: 翡翠森林·外围林地\n- **生命周期**: 多年生\n\n## 外观\n\n星火藤的藤蔓呈深褐色，表面分布着无数微小的发光点，宛如夜空中的繁星。这些光点在夜间尤为明亮，能够照亮周围数米的范围。\n\n## 特性\n\n1. **恒温发热**: 藤蔓会持续散发温暖，但不会灼伤\n2. **光强调节**: 能根据环境光线自动调节亮度\n3. **缠绕生长**: 会缠绕在树木或其他支撑物上生长\n\n## 用途\n\n- 制作永不熄灭的灯笼\n- 用作天然的暖手炉\n- 提取发光粉末用于魔法道具', 2),
        ('回声蘑菇', 'Fungus echoica', '翡翠森林·树心圣地', '生长在世界之树根部的神奇蘑菇。轻轻敲击蘑菇的伞盖，它会发出悦耳的回声。据说这些回声是世界之树在低语。', '# 回声蘑菇\n\n## 基本信息\n\n- **名称**: 回声蘑菇\n- **学名**: Fungus echoica\n- **栖息地**: 翡翠森林·树心圣地\n- **大小**: 伞盖直径5-30cm\n\n## 外观\n\n回声蘑菇拥有乳白色的菌柄和淡紫色的伞盖。伞盖表面有着类似年轮的环形纹理，每一圈纹理代表它记录了多少年的「树语」。\n\n## 特性\n\n1. **声音记忆**: 能够记录和回放周围的声音\n2. **树语翻译**: 据说是唯一能「翻译」世界之树低语的媒介\n3. **共鸣生长**: 附近的回声蘑菇会形成共鸣网络\n\n## 传说\n\n古老的精灵族会利用回声蘑菇记录重要的历史事件。据说在树心圣地深处，有一片巨大的回声蘑菇群落，保存着创世以来的所有记忆。', 3)");

        $pdo->exec("INSERT INTO `creatures` (`name`, `species`, `habitat`, `description`, `content`, `sort_order`) VALUES
        ('星羽蝶', '幻翼生物', '星庭·晨曦岛', '拥有一对星辉翅膀的神秘蝴蝶。它们以星光为食，翅膀上的纹路宛如星图，据说每一只星羽蝶的翅膀上都绘制着一个人的命运。', '# 星羽蝶\n\n## 基本信息\n\n- **名称**: 星羽蝶\n- **物种**: 幻翼生物\n- **栖息地**: 星庭·晨曦岛\n- **体型**: 翼展约20cm\n\n## 外观\n\n星羽蝶的翅膀呈半透明状，上面布满了闪烁的星点，如同微缩的星空。翅膀边缘有流苏般的星光触须，飞行时会留下淡淡的光痕。\n\n## 习性\n\n- 以星光为食，只在夜晚活动\n- 群居生物，通常以百只为族群\n- 迁徙时会形成壮观的「星河」景象\n\n## 与人类的关系\n\n星之眷族视星羽蝶为神圣的生物，认为它们是星辰意志的使者。据说如果在流星划过时许愿时看到星羽蝶，愿望就一定会实现。', 1),
        ('影狐', '幻兽', '翡翠森林·密林深处', '能够在影子中穿行的神秘狐狸。一身墨紫色的毛皮在月光下会泛起淡淡的荧光。性格温顺，但极为警惕，很难被人类发现。', '# 影狐\n\n## 基本信息\n\n- **名称**: 影狐\n- **物种**: 幻兽\n- **栖息地**: 翡翠森林·密林深处\n- **体型**: 体长约60cm\n\n## 外观\n\n影狐拥有一身墨紫色的毛皮，在光线下会泛出淡淡的蓝紫色荧光。它的尾巴特别蓬松，末端有白色的毛簇。最特别的是它的眼睛——左眼金色，右眼银色。\n\n## 习性\n\n- 夜行性生物，白天躲藏在树洞或岩缝中\n- 可以潜入影子中进行瞬间移动\n- 拥有极高的智慧，能理解人类的语言\n\n## 传说\n\n据说影狐是森林守护灵的化身。如果能在密林深处见到一只影狐并得到它的信任，就会被森林所祝福。', 2),
        ('霜角鹿', '冰原兽', '北境雪国·永冻平原', '北境雪国的圣兽，头顶巨大的冰晶鹿角。它的蹄子踏过之处会绽放出冰花，呼出的气息能凝结成雪花。', '# 霜角鹿\n\n## 基本信息\n\n- **名称**: 霜角鹿\n- **物种**: 冰原兽\n- **栖息地**: 北境雪国·永冻平原\n- **体型**: 肩高约2m\n\n## 外观\n\n霜角鹿通体雪白，毛皮柔软而厚实。最引人注目的是它头顶那对由纯冰凝结而成的鹿角——晶莹剔透，内部流转着淡蓝色的光。鹿角每年都会脱落再生，脱落的角是极为珍贵的魔法材料。\n\n## 习性\n\n- 群居生物，以数十只为群体迁徙\n- 以雪原上生长的冰苔为食\n- 能够在暴风雪中自由穿行\n\n## 文化意义\n\n在北境雪国的文化中，霜角鹿被视为神圣的动物。传说雪国的第一位国王就是骑乘着霜角鹿统一了北方部落。', 3)");
    }

    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="UTF-8"><title>数据库初始化</title>';
    echo '<style>body{font-family:sans-serif;max-width:600px;margin:80px auto;padding:20px;background:#f0f0f5;}.card{background:#fff;border-radius:12px;padding:32px;box-shadow:0 4px 24px rgba(0,0,0,.08);text-align:center;}h1{color:#6b5b7b;}.btn{display:inline-block;margin-top:20px;padding:12px 32px;background:#7c6b8f;color:#fff;border-radius:8px;text-decoration:none;}</style>';
    echo '</head><body><div class="card"><h1>✅ 数据库初始化成功！</h1>';
    echo '<p>数据库 <strong>' . DB_NAME . '</strong> 及所有表已创建，并已填充示例数据。</p>';
    echo '<a href="' . BASE_URL . '/" class="btn">前往展览馆首页</a>';
    echo '</div></body></html>';

} catch (PDOException $e) {
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="UTF-8"><title>错误</title><style>body{font-family:sans-serif;max-width:600px;margin:80px auto;padding:20px;}pre{background:#fee;padding:16px;border-radius:8px;overflow-x:auto;}</style></head><body>';
    echo '<h1>❌ 数据库初始化失败</h1><pre>' . h($e->getMessage()) . '</pre>';
    echo '</body></html>';
}