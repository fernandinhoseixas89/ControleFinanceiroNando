
-- COMANDO PARA INSERIR (INSERT)

-- insert into nome_da_tabela (colunas) values(valores)

insert into tb_usuario
(nome_usuario, email_usuario, senha_usuario, data_cadastro)
values('Ana Maria','ana@gmail.com','123456','2025-08-11');

insert into tb_categoria 
(nome_categoria, id_usuario) 
values ('Aluguel', 1); 

insert into tb_empresa (nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
values('CMSouza', '43999873321','Rua Joao Huss 777', 1);

insert into tb_conta (banco_conta, agencia_conta, numero_conta, saldo_conta, id_usuario)
values ('Santander', '7752', '574235', 15000, 1); 

insert into tb_movimento (tipo_movimento, data_movimento, valor_movimento, obs_movimento, id_empresa, id_conta, id_categoria, id_usuario)
value (2, '2025-08-27', 2500, 'Aluguel', 1, 3, 1, 1);


