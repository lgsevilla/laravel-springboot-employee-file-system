package com.lsevilla.employeefileservice.service;

import java.util.List;

import org.springframework.stereotype.Service;

import com.lsevilla.employeefileservice.model.EmployeeFileRecord;
import com.lsevilla.employeefileservice.repository.EmployeeFileRecordRepository;

@Service
public class EmployeeFileRecordService {

    private final EmployeeFileRecordRepository repository;

    public EmployeeFileRecordService(EmployeeFileRecordRepository repository) {
        this.repository = repository;
    }

    public List<EmployeeFileRecord> getRecordsByUserId(Long userId) {
        return repository.findByUserId(userId);
    }

    public EmployeeFileRecord createRecord(EmployeeFileRecord record) {
        return repository.save(record);
    }
}
