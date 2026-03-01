FROM registry.cn-qingdao.aliyuncs.com/elinkint/renrenshop_nginx_php:v1
COPY --chown=1000:1000 . /www
RUN chmod +x /www/_client/renren-client
