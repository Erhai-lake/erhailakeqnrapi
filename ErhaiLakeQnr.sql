-- 创建数据库
CREATE DATABASE IF NOT EXISTS `ErhaiLakeQnr` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 指定数据库
USE ErhaiLakeQnr;

-- 创建用户表
CREATE TABLE `users`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id',
  `name` VARCHAR(255) NOT NULL COMMENT '用户名',
  `password` varchar(255) NOT NULL COMMENT '密码',
  `groups` varchar(255) NOT NULL COMMENT '用户组',
  `state` int(11) NOT NULL DEFAULT 1 COMMENT '状态',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 用户组
CREATE TABLE `groups`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id',
  `name` varchar(255) NOT NULL COMMENT '用户组组名',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 问卷列表
CREATE TABLE `questionnaire`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id',
  `name` varchar(255) NOT NULL COMMENT '问卷名',
  `ReleaseTime` varchar(255) NOT NULL COMMENT '开始时间',
  `EndTime` varchar(255) NOT NULL COMMENT '结束时间',
  `groups` varchar(255) NOT NULL DEFAULT '' COMMENT '用户组',
  `Num` int(11) NOT NULL DEFAULT 0 COMMENT '提交人数',
  `questionbank` varchar(255) NOT NULL COMMENT '题库ID',
  `violation` int(11) NOT NULL DEFAULT 0 COMMENT '允许违规次数',
  `lock` int(11) NOT NULL DEFAULT 0 COMMENT '锁定次数',
  `state` varchar(255) NOT NULL DEFAULT '正常' COMMENT '状态',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 快捷链接
CREATE TABLE `quickjump`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id',
  `icon` varchar(255) NOT NULL COMMENT '图标库的Icon',
  `text` varchar(255) NOT NULL COMMENT '标题',
  `url` text NOT NULL COMMENT '链接',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 题库
CREATE TABLE `questionbank`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id',
  `name` varchar(255) NOT NULL COMMENT '题库名称',
  `qnr` longtext NULL COMMENT '题目id',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 题目
CREATE TABLE `topic`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id',
  `type` varchar(255) NOT NULL COMMENT '类型',
  `index` varchar(255) NOT NULL COMMENT '序号',
  `score` varchar(255) NOT NULL COMMENT '分值',
  `topic` longtext NOT NULL COMMENT '题目',
  `option` longtext NULL COMMENT '选项',
  `answer` longtext NULL COMMENT '参考答案',
  `analysis` longtext NULL COMMENT '解析',
  `ai` varchar(255) NOT NULL COMMENT '自动批改',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 提交问卷存储
CREATE TABLE `storage` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT 'id',
  `questionnaireid` int NOT NULL COMMENT '问卷ID',
  `users` varchar(255) NOT NULL COMMENT '用户',
  `groups` varchar(255) NOT NULL COMMENT '用户组',
  `startingtime` datetime NOT NULL COMMENT '开始时间',
  `submissiontime` datetime NOT NULL COMMENT '提交时间',
  `violation` int NOT NULL DEFAULT 0 COMMENT '违规次数',
  `content` longtext NOT NULL COMMENT '提交内容',
  `score` varchar(255) NULL COMMENT '分数',
  `errorid` longtext NULL COMMENT '错题列表id',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 插入用户组数据
INSERT INTO `groups` (`id`, `name`) VALUES (1, 'admin');
INSERT INTO `groups` (`id`, `name`) VALUES (2, '默认用户组');

-- 插入用户数据
INSERT INTO `users` (`id`, `name`, `password`, `groups`, `state`) VALUES (1, 'Erhai_lake', 'aaa070826aaa', 'admin', 1);
INSERT INTO `users` (`id`, `name`, `password`, `groups`, `state`) VALUES (2, 'Test', '123456', '默认用户组', 1);

-- 插入快捷链接数据
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (1, 'Bilibili', 'Bilibili', '//www.bilibili.com');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (2, 'GitHub', 'GitHub', '//github.com');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (3, 'Gitee', 'Gitee', '//gitee.com');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (4, 'Vue', 'Vue', '//cn.vuejs.org');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (5, 'ElementPlus', 'Element Plus', '//element-plus.org/zh-CN');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (6, 'ElakeLogo', '官网', '//elake.top');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (7, 'ElakeLogo', '云盘', '//alist.elake.top');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (8, 'ElakeLogo', 'ChatGPT镜像', '//gpt.elake.top');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (9, 'ElakeLogo', '文档', '//docs.elake.top');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (10, 'ElakeLogo', 'API', '//api.elake.top');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (11, 'Youtube', 'Youtube', '//www.youtube.com');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (12, 'Discord', 'Discord', '//discord.com');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (13, 'XTwitter', 'X', '//twitter.com');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (14, 'Twitch', 'Twitch', '//www.twitch.tv');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (15, 'Facebook', 'Facebook', '//www.facebook.com');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (16, 'AliyunCloud', '阿里云', '//cn.aliyun.com');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (17, 'TencentCloud', '腾讯云', '//cloud.tencent.com');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (18, 'BaiduCloud', '百度云', '//cloud.baidu.com');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (19, 'HuaweiCloud', '华为云', '//www.huaweicloud.com');
INSERT INTO `quickjump` (`id`, `icon`, `text`, `url`) VALUES (20, 'QingCloud', '青云', '//www.qingcloud.com');

-- 插入题库数据
INSERT INTO `questionbank` (`id`, `name`, `qnr`) VALUES (1, '测试用题库', '2,3,4,5,6,7,8,9,10,11,12');

-- 插入题目数据
INSERT INTO `topic` (`id`, `type`, `index`, `score`, `topic`, `option`, `answer`, `analysis`, `ai`) VALUES (2, '单选题', '1', '2', '1+1=?', 'A|:|1,B|:|2,C|:|3,D|:|5', 'B', '1+1等于2是因为这是我们的常识和数学定义所确定的结果.\n在十进制数字系统中,我们用0到9这10个数字表示所有数,当我们将数字1加上数字1时(即1+1),等于的结果是2.\n这是由我们的数学规则和定义所决定的.', '1');
INSERT INTO `topic` (`id`, `type`, `index`, `score`, `topic`, `option`, `answer`, `analysis`, `ai`) VALUES (3, '单选题', '2', '2', '世界上最大的洲是?', 'A|:|南美洲,B|:|非洲,C|:|亚洲,D|:|欧洲', 'C', '亚洲是世界上最大的洲,占地球总陆地面积的三分之一以上.', '1');
INSERT INTO `topic` (`id`, `type`, `index`, `score`, `topic`, `option`, `answer`, `analysis`, `ai`) VALUES (4, '单选题', '3', '2', '世界上最长的河流是?', 'A|:|尼罗河,B|:|亚马逊河,C|:|黄河,D|:|密西西比河', 'B', '亚马逊河是世界上最长的河流,全长约6,400公里.', '1');
INSERT INTO `topic` (`id`, `type`, `index`, `score`, `topic`, `option`, `answer`, `analysis`, `ai`) VALUES (5, '多选题', '4', '2', '下列哪些是面向对象编程语言?', 'A|:|Java,B|:|C++,C|:|Html,D|:|Python', 'A,B,D', '面向对象编程语言是一种编程范型,Java,C++和Python都是面向对象编程语言,而Html是一种标记语言,不属于编程语言.', '1');
INSERT INTO `topic` (`id`, `type`, `index`, `score`, `topic`, `option`, `answer`, `analysis`, `ai`) VALUES (6, '多选题', '5', '2', '哪些是常见的数据库系统?', 'A|:|MySQL,B|:|PostgreSQL,C|:|Apache,D|:|MongoDB', 'A,B,D', 'MySQL,PostgreSQL和MongoDB都是常见的数据库系统,而Apache是一个开源的Web服务器软件,不是数据库系统.', '1');
INSERT INTO `topic` (`id`, `type`, `index`, `score`, `topic`, `option`, `answer`, `analysis`, `ai`) VALUES (7, '多选题', '6', '2', '下列哪些是美国文学的代表作品?', 'A|:|<老人与海>,B|:|<鲁宾逊飘流记>,C|:|<嘉莉妹妹>,D|:|<杀死一只知更鸟>', 'A,C,D', '<老人与海>,<嘉莉妹妹>和<杀死一只知更鸟>都是美国文学的代表作品,而<鲁宾逊飘流记>是英国作家笛福的作品.', '1');
INSERT INTO `topic` (`id`, `type`, `index`, `score`, `topic`, `option`, `answer`, `analysis`, `ai`) VALUES (8, '填空题', '7', '2', '非洲最高峰是________山,海拔________米.', '1,2', '基尔伊尼亚山||4550', '埃塞俄比亚的基尔伊尼亚山是非洲的最高峰,海拔约为 4,550 米.', '1');
INSERT INTO `topic` (`id`, `type`, `index`, `score`, `topic`, `option`, `answer`, `analysis`, `ai`) VALUES (9, '填空题', '8', '2', '世界上最长的河流是________河,全长约________公里.', '1,2', '尼罗河||6650', '尼罗河是世界上最长的河流,全长约为 6,650 公里.', '1');
INSERT INTO `topic` (`id`, `type`, `index`, `score`, `topic`, `option`, `answer`, `analysis`, `ai`) VALUES (10, '填空题', '9', '2', '第一次世界大战爆发于________年,持续了________年.', '1,2', '1914||4', '第一次世界大战于1914年爆发,一直持续到1918年.', '1');
INSERT INTO `topic` (`id`, `type`, `index`, `score`, `topic`, `option`, `answer`, `analysis`, `ai`) VALUES (11, '多选题', '10', '10', '图片测试的题目,答案:ABCD\n\n![测试](https://api.huxianbk.cn/api/ecybzb?id=1)', 'A|:|testA\n\n![测试](https://api.huxianbk.cn/api/ecybzb?id=2),B|:|testB\n\n![测试](https://api.huxianbk.cn/api/ecybzb?id=3),C|:|testC\n\n![测试](https://api.huxianbk.cn/api/ecybzb?id=4),D|:|testD\n\n![测试](https://api.huxianbk.cn/api/ecybzb?id=5)', 'A,B,C,D', '解析测试\n\n![测试](https://api.huxianbk.cn/api/ecybzb?id=6)', '1');
INSERT INTO `topic` (`id`, `type`, `index`, `score`, `topic`, `option`, `answer`, `analysis`, `ai`) VALUES (12, '单选题', '11', '2', '代码测试\nCss Less\n\n``` Css\n.QuestionBank {\n  margin: 20px;\n  padding: 20px;\n  background: #fff;\n\n  .Item {\n    display: grid;\n    grid-template-columns: 20px repeat(4, 1fr);\n    text-align: center;\n    transition: all 0.15s;\n\n    div {\n      padding: 10px;\n      border: 1px solid #F0F0F0;\n      display: flex;\n      justify-content: center;\n      align-items: center;\n\n      .More {\n        padding: 10px 50px;\n      }\n    }\n  }\n```', 'A|:|代码测试\nCss Less\n\n``` Css\n.Tool {\n  margin-top: 20px;\n  padding: 0 20px;\n  display: grid;\n  grid-template-columns: auto 1fr auto;\n}\n\n.QuestionBank {\n  margin: 20px;\n  padding: 20px;\n  background: #fff;\n  }\n```', 'A', '', '1');


-- 插入问卷数据
INSERT INTO `questionnaire` (`id`, `name`, `ReleaseTime`, `EndTime`, `groups`, `Num`, `questionbank`, `violation`, `lock`, `state`) VALUES (1, '测试用的问卷', 'Sat Jan 01 1966 00:00:00 GMT 0800 (中国标准时间)', 'Fri Dec 31 2100 00:00:00 GMT 0800 (中国标准时间)', 'admin,默认用户组', 0, '1', 5, 3 ,'正常');
