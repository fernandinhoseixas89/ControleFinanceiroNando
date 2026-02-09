select nome_usuario, email_usuario
   from tb_usuario;
   
 select nome_usuario, nome_categoria, email_usuario
   from tb_categoria
inner join tb_usuario 
		on tb_categoria.id_usuario = tb_usuario.id_usuario;
        
 select nome_usuario, nome_empresa
   from tb_empresa
inner join tb_usuario
        on tb_empresa.id_usuario = tb_usuario.id_usuario;
        
        
   -- junção com inner join e ligamos aS chaveS das tabelas com o ON     
        select nome_categoria, 
               nome_usuario,
               email_usuario              
          from tb_categoria
    inner join tb_usuario
            on tb_categoria.id_usuario = tb_usuario.id_usuario;
            
            
            
            
        select banco_conta,
               agencia_conta,
               numero_conta,
               saldo_conta,
               nome_usuario
          from tb_conta 
    inner join tb_usuario
            on tb_conta.id_usuario = tb_usuario.id_usuario;
            
            
            
       select tipo_movimento,
              data_movimento,
              valor_movimento,
              nome_categoria,
              nome_empresa,
              banco_conta,
              nome_usuario
         from tb_movimento
   inner join tb_categoria  
           on tb_movimento.id_categoria = tb_categoria.id_categoria
   inner join tb_conta
           on tb_movimento.id_conta = tb_conta.id_conta
   inner join tb_empresa
	   on tb_movimento.id_empresa = tb_empresa.id_empresa
   inner join tb_usuario
           on tb_movimento.id_usuario = tb_usuario.id_usuario
        where tipo_movimento = 1 
          and data_movimento = '2025-08-28'  
            
            
            
            
            
            
            
        
        
        
        