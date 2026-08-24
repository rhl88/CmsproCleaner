<?php

namespace App\Apps\CmsproCleaner;

class Install
{
    public function install(): void
    {
        // 清理助手直接扫描各应用 manifest.json，无需建表
    }

    public function uninstall(): void
    {
        // 无数据库表，无需回滚
    }

    public function upgrade(string $fromVersion, string $toVersion): void
    {
        // 暂无需升级操作
    }
}
