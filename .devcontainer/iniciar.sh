#!/usr/bin/env bash
# Inicia o site se ele ainda não estiver rodando.
if ! curl -fsS --max-time 3 http://127.0.0.1:8000/servicos.php >/dev/null 2>&1; then
    nohup php -S 0.0.0.0:8000 router.php >/tmp/patas-e-cia.log 2>&1 </dev/null &
fi
