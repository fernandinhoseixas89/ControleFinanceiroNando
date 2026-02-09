-- letra% (busca pelas iniciais)   %letra% (todas as palavras que contenahm os valores pesquisados    %letra (busca pelo final da palavra pesquisada)

select nome_usuario, data_cadastro
  from tb_usuario
 where nome_usuario like '%f%'; 
 
 select nome_usuario, data_cadastro
  from tb_usuario
 where data_cadastro between '2025-08-01'  and '2025-08-31';
 
 select banco_conta, agencia_conta, saldo_conta
   from tb_conta
  where id_usuario = 1;
  
    select us.id_usuario as id,
           us.nome_usuario as nome,
           us.email_usuario as email,
           ca.nome_categoria,
           mo.obs_movimento
      from tb_categoria as ca
inner join tb_usuario as us
        on ca.id_usuario = us.id_usuario
inner join tb_movimento as mo
        on mo.id_categoria = ca.id_categoria
     where mo.tipo_movimento = 2
       and mo.valor_movimento > 100
       and mo.obs_movimento is not null
  order by mo.valor_movimento;
  
  
   select count(valor_movimento) as contar
     from tb_usuario
	where email_usuario = 'fernandinhoseixas@hotmail.com';
  
           
           
           select * from tb_movimento;
           select * from tb_categoria;
           select * from tb_empresa;
           select * from tb_conta;
           select * from tb_usuario;
           
           insert into tb_movimento (tipo_movimento, data_movimento, valor_movimento, obs_movimento, id_categoria, id_empresa, id_conta, id_usuario) values (1, now(), 1250.50, null, 2)
  
  