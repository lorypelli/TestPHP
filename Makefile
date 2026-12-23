.PHONY: all start down setup up htpasswd otpsecret composer
RUNTIMES := docker podman
CMD := $(firstword $(foreach r,$(RUNTIMES),$(if $(shell $(r) --version),$(r))))
all: start down setup up htpasswd otpsecret
start:
	@$(CMD) desktop start || exit 0
down:
	@$(CMD) compose down
setup:
	@python3 setup.py
up:
	@$(CMD) compose up -d
htpasswd:
	@$(CMD) compose run --rm --no-deps nginx bash ./htpasswd.sh
otpsecret:
	@$(CMD) compose run --rm --no-deps -v ./.env:/setup/.env php bash ./otpsecret.sh
composer:
	@$(CMD) compose run --rm composer composer $(filter-out $@,$(MAKECMDGOALS))
%:
	@: