В КАЧЕСТВЕ БД ИСПОЛЬЗОВАЛА POSTGRESQL, чтобы видеть реальнкю работу с сервером и проверить работу кириллицы 
Работа с кириллицей в Laravel API через PowerShell

Проблема
При отправке JSON с кириллицей напрямую через PowerShell строки могут портиться и превращаться в "??????". 
Это связано с тем, что PowerShell по умолчанию не кодирует тело запроса в UTF-8.

Решение
1. Формировать JSON через ConvertTo-Json:
   ```powershell
   $body = @{
       title = "Новая задача"
       description = "Проверка кириллицы"
       completed = $false
   } | ConvertTo-Json -Depth 3 -Compress

2. Отправлять запрос с явным указанием UTF-8:

Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/tasks" `
  -Method Post `
  -ContentType "application/json; charset=utf-8" `
  -Body $body