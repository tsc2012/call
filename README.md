# 点名呼叫系统

一个基于PHP的点名呼叫系统，包含呼叫端和被呼叫端，支持语音播报功能。

## 功能特点

- 📢 **呼叫端**：老师使用，发起点名呼叫
- 🔊 **广播端**：全班公共广播，自动语音播报
- 📝 **学生管理**：添加、编辑、删除学生信息
- 🔔 **语音播报**：自动朗读"XXX，请到老师办公室"
- 🎲 **随机点名**：支持随机选择学生
- 📊 **状态显示**：实时显示学生状态（等待中/呼叫中/已响应）

## 技术栈

- PHP 7.0+
- JavaScript (Web Speech API)
- HTML5 / CSS3
- JSON 文件存储

## 项目结构

```
├── index.php          # 首页入口
├── caller.php         # 呼叫端（老师使用）
├── receiver.php       # 被呼叫端（公共广播）
├── api.php            # API接口
├── config.php         # 配置文件
├── README.md          # 项目说明
└── data/              # 数据目录（自动创建）
    ├── students.json   # 学生数据
    └── calls.json      # 呼叫记录
```

## 快速开始

### 1. 环境要求

- Web服务器（如 Apache、Nginx）
- PHP 7.0 或更高版本
- 现代浏览器（支持 Web Speech API）

### 2. 部署步骤

1. 将所有文件放入Web服务器目录
2. 确保 `data/` 目录有写入权限
3. 访问首页：`http://your-domain/index.php`

### 3. 预置数据

系统首次运行时会自动创建8位预置学生：
- 张三、李四、王五、赵六、钱七、孙八、周九、吴十

## 使用说明

### 呼叫端（老师）

访问地址：`http://your-domain/caller.php`

**功能：**
- 点击学生卡片发起呼叫
- 点击「随机点名」随机选择学生
- 悬停学生卡片可编辑或删除学生
- 点击右下角 ➕ 按钮添加新学生
- 点击「重置全部」恢复所有学生状态

### 被呼叫端（公共广播）

访问地址：`http://your-domain/receiver.php`

**功能：**
- 自动检测并播报呼叫
- 语音朗读「XXX，请到老师办公室」
- 显示呼叫计时器
- 显示最近5条呼叫记录

## API接口

| 接口 | 方法 | 描述 |
|------|------|------|
| `api.php?action=getStudents` | GET | 获取学生列表 |
| `api.php?action=callStudent&id=1` | GET | 呼叫指定学生 |
| `api.php?action=callRandom` | GET | 随机呼叫学生 |
| `api.php?action=cancelCall&id=1` | GET | 取消呼叫 |
| `api.php?action=respond&id=1` | GET | 学生响应 |
| `api.php?action=resetAll` | GET | 重置所有状态 |
| `api.php?action=getCurrentCall` | GET | 获取当前呼叫 |
| `api.php?action=getLastCalls` | GET | 获取最近呼叫记录 |
| `api.php?action=updateStudent&id=1&name=新姓名` | GET | 修改学生姓名 |
| `api.php?action=addStudent&name=姓名` | GET | 添加新学生 |
| `api.php?action=deleteStudent&id=1` | GET | 删除学生 |

## 浏览器兼容性

- ✅ Chrome 60+
- ✅ Firefox 56+
- ✅ Safari 14.1+
- ✅ Edge 79+

## 注意事项

1. 语音功能需要浏览器支持 Web Speech API
2. 首次使用可能需要点击页面激活音频
3. 确保服务器目录有写入权限

## 许可证

MIT License
